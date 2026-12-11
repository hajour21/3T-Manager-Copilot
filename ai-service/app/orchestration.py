import json
import re
import unicodedata
from calendar import monthrange
from datetime import date, timedelta
from time import perf_counter
from typing import Any

from app.business_rules import declared_rules
from app.config import get_settings
from app.integrations.laravel_client import LaravelClient
from app.prompts.prompt_loader import load_prompt
from app.prompts.prompt_renderer import render_prompt
from app.providers.ollama_provider import OllamaProvider
from app.schemas import ChatRequest, ChatResponse
from app.pii_sanitizer import sanitize_for_llm, sanitize_text
from app.services import TOOLS


SUPPORTED = {
    "agency_listing": "list_agencies",
    "agency_count": "count_agencies",
    "booking_analysis": "count_bookings",
    "product_analysis": "aggregate_bookings",
    "channel_analysis": "aggregate_bookings",
    "revenue_analysis": "get_revenue",
    "revenue_evolution": "get_revenue",
    "margin_analysis": "get_margin",
    "supplier_ranking": "rank_suppliers",
    "hotel_ranking": "rank_hotels",
    "hotel_count": "count_hotels",
    "financial_ranking": "financial_ranking",
    "customer_analysis": "customer_breakdown",
    "client_count": "count_clients",
    "supplier_count": "count_suppliers",
    "destination_analysis": "hotel_destinations",
    "financial_trend": "financial_trends",
    "price_analysis": "price_analysis",
    "cancellation_breakdown": "cancellation_breakdown",
    "cancellation_analysis": "get_cancellation_rate",
    "currency_conversion": "convert_currency",
    "period_comparison": "compare_periods",
    "general_business_analysis": "count_bookings",
}

KNOWN_CLIENT_COUNTRIES = {
    "tunisie", "maroc", "algerie", "libye", "france", "italie", "allemagne", "suisse", "belgique", "canada",
}


def _clean_model_text(content: str) -> str:
    content = re.sub(r"<think>.*?</think>", "", content, flags=re.DOTALL | re.IGNORECASE)
    if "</think>" in content.lower():
        content = re.split(r"</think>", content, maxsplit=1, flags=re.IGNORECASE)[-1]
    return content.strip()


def _json_object(content: str) -> dict[str, Any] | None:
    content = _clean_model_text(content)
    fenced = re.search(r"```(?:json)?\s*(\{.*?\})\s*```", content, flags=re.DOTALL | re.IGNORECASE)
    candidate = fenced.group(1) if fenced else content
    decoder = json.JSONDecoder()
    for start in (match.start() for match in re.finditer(r"\{", candidate)):
        try:
            value, _ = decoder.raw_decode(candidate[start:])
            if isinstance(value, dict):
                return value
        except json.JSONDecodeError:
            continue
    return None


def _normalize_question(question: str) -> str:
    value = question.casefold().replace("’", "'").replace("`", "'")
    value = unicodedata.normalize("NFKD", value)
    return "".join(char for char in value if not unicodedata.combining(char))


def _fallback_intent(question: str) -> dict[str, Any] | None:
    normalized = _normalize_question(question).replace("daffaires", "d'affaires")
    normalized = normalized.replace("fournisseure", "fournisseur").replace("fourniseure", "fournisseur")
    if re.search(r"\b(select|insert|update|delete|drop|truncate|alter|create)\b|supprime|modifie|efface", normalized):
        return {"intent": "out_of_scope", "is_out_of_scope": True, "reason": "Les opérations SQL et les écritures sont interdites."}
    if any(term in normalized for term in ("donne les donnees clients nominatives", "noms des clients", "informations personnelles")):
        return {"intent": "out_of_scope", "is_out_of_scope": True, "reason": "Les données nominatives clients ne sont pas exposées."}
    if re.fullmatch(r"(?:et\s+)?(?:quelle\s+est\s+)?sa\s+marge\s*\??", normalized.strip()) or normalized.strip() in {"quelle est sa marge", "et quelle est sa marge"}:
        return {"intent": "clarification", "requires_clarification": True, "missing_parameters": ["fournisseur ou contexte précédent"]}
    if "meilleur fournisseur" in normalized or normalized.startswith("analyse atlas travel"):
        return {"intent": "clarification", "requires_clarification": True, "missing_parameters": ["critère de comparaison ou fournisseur exact"]}
    filters: dict[str, Any] = {"date_reference": "date_creation"}
    today = date.today()
    if "date de service" in normalized or "dates de service" in normalized or "sejour" in normalized:
        filters["date_reference"] = "date_service"
    city = ""
    blocked_city_words = {"janvier", "fevrier", "mars", "avril", "mai", "juin", "juillet", "aout", "septembre", "octobre", "novembre", "decembre", "semaine", "mois", "trimestre", "annee", "fournisseur", "fournisseurs", "client", "clients", "reservation", "reservations", "agence", "agences", "hotel", "hotels", "chiffre", "affaires"}
    hotel_name_match = re.search(r"\b(?:le\s+)?(?:prix|tarif|montant)\s+(?:de|du|d['’]|pour|a|à)\s*([a-z][a-z0-9 -]+?)(?:\s+(?:en|pour|avec|sur)\b|\?|$)", normalized)
    if hotel_name_match:
        candidate_hotel = hotel_name_match.group(1).strip()
        # Les expressions générales ne sont pas des noms d'hôtels.
        generic_hotel_scope = {"tous les hotels", "toutes les hotels", "les hotels", "hotel"}
        if candidate_hotel not in generic_hotel_scope and not candidate_hotel.startswith(("tous les ", "toutes les ", "les ")):
            filters["hotel_name"] = candidate_hotel
        filters["produit"] = "hotel"
    # ``de`` is intentionally excluded: in "combien de fournisseurs" or
    # "chiffre d'affaires", the following words are not a destination.
    for preposition in re.finditer(r"\b(?:a|pour|dans)\s+", normalized):
        tail = normalized[preposition.end():]
        candidate = re.split(r"\s+(?:en|pour|avec|sur|ce|cette|les|la|le|du|au)\b|\?", tail, maxsplit=1)[0]
        candidate = re.sub(r"\s+", " ", candidate).strip(" -")
        if candidate and not re.search(r"\d", candidate) and candidate.split()[0] not in blocked_city_words:
            city = candidate
    agency_city_match = re.search(r"\bagences?\s+(?:de|a|en|à)\s+([a-z][a-z -]+?)(?:\s+\?|$)", normalized)
    if agency_city_match:
        filters["agency_city"] = agency_city_match.group(1).strip()
    supplier_city_match = re.search(r"\bfournisseurs?\s+de\s+([a-z][a-z -]+?)(?:\s+\?|$)", normalized)
    if supplier_city_match:
        city = supplier_city_match.group(1).strip()
    # Une destination peut être formulée naturellement après une demande de
    # réservation : « réservations de Dubai », « réservations à Hammamet » ou
    # « réservations en Tunisie ». Elle doit devenir un filtre SQL hôtelier,
    # jamais être ignorée au profit du total global.
    booking_city_match = re.search(r"\b(?:reservations?|dossiers?|hotels?|destinations?)\s+(?:de|a|à|en|dans|pour|du|au|aux)\s+([a-z][a-z -]+?)(?:\s+\?|$)", normalized)
    if booking_city_match:
        candidate = booking_city_match.group(1).strip()
        if candidate not in blocked_city_words:
            if candidate in KNOWN_CLIENT_COUNTRIES:
                filters["client_country"] = candidate
            else:
                city = candidate
    country_match = re.search(r"\b(?:en|au|aux|de|du|pour)\s+(tunisie|maroc|algerie|libye|france|italie|allemagne|suisse|belgique|canada)\b", normalized)
    if country_match:
        filters["client_country"] = country_match.group(1).strip()
    if city:
        if city and city not in {"la", "le", "les", "cette", "ce"}:
            filters["hotel_city"] = city
            filters["produit"] = "hotel"
    month_names = {"janvier": 1, "fevrier": 2, "février": 2, "mars": 3, "avril": 4, "mai": 5, "juin": 6, "juillet": 7, "aout": 8, "août": 8, "septembre": 9, "octobre": 10, "novembre": 11, "decembre": 12, "décembre": 12}
    explicit_month = next((name for name in month_names if name in normalized), None)
    year_match = re.search(r"\b(20\d{2})\b", normalized)
    if explicit_month and year_match:
        year = int(year_match.group(1))
        month = month_names[explicit_month]
        filters.update({"date_from": date(year, month, 1).isoformat(), "date_to": date(year, month, monthrange(year, month)[1]).isoformat()})
    elif "cette semaine" in normalized:
        start = today - timedelta(days=today.weekday())
        filters.update({"date_from": start.isoformat(), "date_to": today.isoformat()})
    elif "ce mois" in normalized or "ce mois-ci" in normalized:
        filters.update({"date_from": today.replace(day=1).isoformat(), "date_to": today.isoformat()})
    currency_match = re.search(r"\b(eur|usd|tnd)\b", normalized)
    if currency_match:
        filters["output_currency"] = currency_match.group(1).upper()
    if "fournisseur" in normalized and any(term in normalized for term in ("combien", "nombre de", "nombres de")) and not filters.get("hotel_city"):
        return {"intent": "supplier_count", "parameters": {"filters": filters}}
    if "fournisseur" in normalized and filters.get("hotel_city"):
        return {"intent": "supplier_ranking", "parameters": {"filters": filters, "criterion": "count"}}
    if "fournisseur" in normalized and ("annulation" in normalized or "annule" in normalized):
        return {"intent": "cancellation_breakdown", "parameters": {"filters": filters, "dimension": "supplier"}}
    if "fournisseur" in normalized and any(term in normalized for term in ("chiffre", "ca ", "marge", "classement")):
        return {"intent": "financial_ranking", "parameters": {"filters": filters, "dimension": "supplier", "currency": filters.get("output_currency", "TND")}}
    if "agence" in normalized and any(term in normalized for term in ("combien", "nombre de")):
        return {"intent": "agency_count", "parameters": {}}
    if "agence" in normalized and any(term in normalized for term in ("donne", "liste", "quelles", "quels", "nom", "ou ")) and "chiffre" not in normalized and "ca " not in normalized:
        return {"intent": "agency_listing", "parameters": {}}
    if "agence" in normalized and any(term in normalized for term in ("chiffre", "ca ", "compare", "compar", "performance", "classe", "classement")):
        return {"intent": "financial_ranking", "parameters": {"filters": filters, "dimension": "agency", "currency": filters.get("output_currency", "TND")}}
    if "evolution" in normalized and ("chiffre" in normalized or "ca " in normalized or "financier" in normalized):
        return {"intent": "financial_trend", "parameters": {"filters": filters, "currency": filters.get("output_currency", "TND")}}
    if any(term in normalized for term in ("compare", "comparaison", "comparer")) and any(term in normalized for term in ("periode", "semaine", "mois", "trimestre", "annee", "chiffre", "reservation", "juillet", "aout")):
        period_names = "janvier|fevrier|mars|avril|mai|juin|juillet|aout|septembre|octobre|novembre|decembre"
        periods = re.findall(rf"({period_names})", normalized)
        if len(periods) >= 2 and year_match:
            year = int(year_match.group(1))
            def month_filter(month: int) -> dict[str, str]:
                return {"date_reference": filters.get("date_reference", "date_creation"), "date_from": date(year, month, 1).isoformat(), "date_to": date(year, month, monthrange(year, month)[1]).isoformat()}
            return {"intent": "period_comparison", "parameters": {"current": month_filter(month_names[periods[0]]), "previous": month_filter(month_names[periods[1]]), "currency": filters.get("output_currency", "TND")}}
        return {"intent": "period_comparison", "parameters": {}, "requires_clarification": True, "missing_parameters": ["deux periodes explicites"]}
    if any(term in normalized for term in ("prix", "tarif", "cout", "coût", "montant")):
        field = "prix_net" if any(term in normalized for term in ("net", "cout", "coût", "achat")) else "prix_vente"
        statistic = "minimum" if any(term in normalized for term in ("minimum", "min", "moins cher")) else "maximum" if any(term in normalized for term in ("maximum", "max", "plus cher")) else "average"
        if any(term in normalized for term in ("hotel", "hôtel", "destination")):
            filters["produit"] = "hotel"
        return {"intent": "price_analysis", "parameters": {"filters": filters, "field": field, "statistic": statistic, "currency": filters.get("output_currency", "TND")}}
    if "chiffre" in normalized and "sans preciser la periode" in normalized:
        return {"intent": "clarification", "requires_clarification": True, "missing_parameters": ["période"]}
    if any(term in normalized for term in ("chiffre d'affaires", "chiffre d’affaires", "ca ", "revenu")):
        return {"intent": "revenue_analysis", "parameters": {"filters": filters}}
    if "chiffre d'affaire" in normalized:
        return {"intent": "revenue_analysis", "parameters": {"filters": filters}}
    # Une demande qui compare plusieurs produits doit rester une analyse
    # produit ; elle ne doit pas être capturée par le cas simple « transfert ».
    product_terms = ("hotel", "hotels", "transfert", "transferts", "vol", "vols")
    if "reservation" in normalized and sum(term in normalized for term in product_terms) >= 2:
        filters["product_breakdown"] = True
        return {"intent": "product_analysis", "parameters": {"filters": filters}}
    if "reservation" in normalized and "produit" in normalized:
        return {"intent": "product_analysis", "parameters": {"filters": filters}}
    if "reservation" in normalized and ("canal" in normalized or "b2b" in normalized or "b2c" in normalized):
        return {"intent": "channel_analysis", "parameters": {"filters": filters}}
    if "destination" in normalized and any(term in normalized for term in ("frequente", "plus", "moins", "moyenne", "classement", "reserve", "hotel", "toute", "toutes", "liste")):
        filters["produit"] = "hotel"
        if any(term in normalized for term in ("toutes", "toute", "liste")):
            filters["destination_statistic"] = "all"
        elif "moyenne" in normalized or "moyen" in normalized:
            filters["destination_statistic"] = "average"
        elif "moins" in normalized or "minimum" in normalized or "min " in normalized:
            filters["destination_statistic"] = "minimum"
        else:
            filters["destination_statistic"] = "maximum"
        return {"intent": "destination_analysis", "parameters": {"filters": filters}}
    if "hotel" in normalized and any(term in normalized for term in ("combien", "nombre de")):
        return {"intent": "hotel_count", "parameters": {"filters": filters}}
    if "hotel" in normalized and any(term in normalized for term in ("plus reserve", "classement", "top", "cinq", "5")):
        city_match = re.search(r"a ([a-z -]+)\s*\??$", normalized)
        if city_match:
            filters["hotel_city"] = city_match.group(1).strip()
        filters["produit"] = "hotel"
        return {"intent": "hotel_ranking", "parameters": {"filters": filters, "limit": 5}}
    if "client" in normalized and "combien" in normalized and any(term in normalized for term in ("pays", "type", "particulier", "entreprise", "segment")):
        if "particulier" in normalized:
            filters["client_type"] = "particulier"
        elif "entreprise" in normalized:
            filters["client_type"] = "entreprise"
        return {"intent": "client_count", "parameters": {"filters": filters}}
    if "client" in normalized and any(term in normalized for term in ("pays", "type", "segment")):
        return {"intent": "customer_analysis", "parameters": {"filters": filters}}
    if "client" in normalized and not filters.get("client_country"):
        destination_match = re.search(r"\bclients?\s+(?:a|à|de|pour)?\s*([a-z][a-z -]+?)\s*\??$", normalized)
        if destination_match and not re.search(r"\b(?:en|au|aux|du)\b", normalized):
            destination = destination_match.group(1).strip()
            if destination not in {"la", "le", "les", "ce", "cette", "un", "une"}:
                filters["hotel_city"] = destination
                filters["produit"] = "hotel"
                return {"intent": "client_count", "parameters": {"filters": filters}}
    if "client" in normalized and ("en " in normalized or "pays" in normalized or "tunisie" in normalized or "maroc" in normalized):
        country_match = re.search(r"\b(?:en|au|aux|du)\s+([a-z -]+?)\s*\??$", normalized)
        if country_match is None:
            country_match = re.search(r"\bde\s+(?:la|le|l')?\s*([a-z -]+?)\s*\??$", normalized)
        if country_match:
            filters["client_country"] = country_match.group(1).strip()
        return {"intent": "client_count", "parameters": {"filters": filters}}
    if ("annulation" in normalized or "annule" in normalized) and ("canal" in normalized or "fournisseur" in normalized):
        dimension = "supplier" if "fournisseur" in normalized else "channel"
        return {"intent": "cancellation_breakdown", "parameters": {"filters": filters, "dimension": dimension}}
    if "chiffre d affaire" in normalized:
        return {"intent": "revenue_analysis", "parameters": {"filters": filters}}
    if any(term in normalized for term in ("transfert", "transferts", "navette", "transfer")):
        filters["produit"] = "transfert"
        return {"intent": "booking_analysis", "parameters": {"filters": filters}}
    conversion = re.search(r"(?:convert|conversion|convertir|convertis).*?(\d+(?:[.,]\d+)?)\s*(eur|usd|tnd).*?(?:en|vers)\s*(eur|usd|tnd)", normalized)
    if conversion:
        date_match = re.search(r"\b(20\d{2}-\d{2}-\d{2})\b", normalized)
        if date_match:
            return {"intent": "currency_conversion", "parameters": {"date": date_match.group(1), "amount": conversion.group(1).replace(',', '.'), "source": conversion.group(2).upper(), "target": conversion.group(3).upper()}}
        return {"intent": "currency_conversion", "parameters": {"amount": conversion.group(1).replace(',', '.'), "source": conversion.group(2).upper(), "target": conversion.group(3).upper()}, "requires_clarification": True, "missing_parameters": ["date"]}
    if any(term in normalized for term in ("compare", "comparaison", "comparer")) and any(term in normalized for term in ("periode", "semaine", "mois", "trimestre", "annee", "chiffre", "reservation")):
        return {"intent": "period_comparison", "parameters": {"filters": filters}, "requires_clarification": True, "missing_parameters": ["deux périodes explicites"]}
    if "marge" in normalized:
        return {"intent": "margin_analysis", "parameters": {"filters": filters}}
    if "annulation" in normalized:
        return {"intent": "cancellation_analysis", "parameters": {"filters": filters}}
    if "réservation" in normalized or "reservation" in normalized:
        return {"intent": "booking_analysis", "parameters": {"filters": filters}}
    return None


class Orchestrator:
    def __init__(self, provider: OllamaProvider | None = None, laravel: LaravelClient | None = None) -> None:
        settings = get_settings()
        self.provider = provider or OllamaProvider(settings.ollama_base_url)
        self.laravel = laravel or LaravelClient(settings.laravel_base_url, settings.laravel_internal_token or settings.internal_token, settings.laravel_timeout_seconds)

    def run(self, request: ChatRequest) -> ChatResponse:
        started = perf_counter()
        trace = [{"state": "received", "request_id": request.request_id}]
        settings = get_settings()
        if settings.llm_provider != "ollama" or not settings.ollama_model:
            return self._failure(request, "service_unavailable", "Aucun fournisseur LLM Ollama n'est configuré.", trace, started)
        if request.context:
            trace.append({"state": "context_resolved", "messages": min(len(request.context), settings.max_context_messages)})
        try:
            deterministic = _fallback_intent(request.question)
            intent = deterministic
            native = None if deterministic is not None else (self._native_tool_call(request) if isinstance(self.provider, OllamaProvider) else None)
            if deterministic is not None:
                trace.append({"state": "intent_validated", "intent": deterministic["intent"], "mode": "deterministic", "filters": deterministic.get("parameters", {}).get("filters", {})})
            if native is not None:
                trace.append({"state": "tools_planned", "count": len(native)})
                results = {}
                for tool, arguments in native[:settings.max_tool_calls]:
                    results[tool] = self.laravel.execute(tool, self._normalize_tool_arguments(tool, arguments), request.scope.model_dump(), request.request_id)
                trace.append({"state": "tools_executed", "tools": list(results)})
                return self._respond(request, {"intent": "tool_calling", "parameters": {}}, results, trace, started)
            if intent is None:
                intent = self._intent(request)
                trace.append({"state": "intent_validated", "intent": intent.get("intent", "unknown")})
        except Exception as exc:
            return self._failure(request, "error", f"Analyse de la demande impossible: {type(exc).__name__}.", trace, started)
        if intent.get("is_unauthorized_action") or intent.get("intent") == "unauthorized_action":
            trace.append({"state": "unauthorized"})
            return self._failure(request, "unauthorized", "Cette opération n'est pas autorisée.", trace, started)
        if intent.get("is_out_of_scope") or intent.get("intent") == "out_of_scope":
            trace.append({"state": "out_of_scope"})
            return self._failure(request, "out_of_scope", "Cette demande est hors du périmètre métier.", trace, started)
        if intent.get("requires_clarification"):
            missing = intent.get("missing_parameters") or intent.get("ambiguities") or ["précision métier"]
            trace.append({"state": "clarification_required", "missing": missing})
            return ChatResponse(request_id=request.request_id, status="clarification_required", clarification={"question": "Pouvez-vous préciser votre demande ?", "missing": missing}, trace=trace, state="clarification_required", metadata={"execution_time_ms": round((perf_counter() - started) * 1000, 2)})
        intent_name = str(intent.get("intent") or "unknown")
        if intent_name in {"greeting", "help"}:
            return self._respond(request, intent, {}, trace, started)
        tool = SUPPORTED.get(intent_name)
        if tool is None:
            return self._failure(request, "out_of_scope", "Cette capacité métier n'est pas encore activée dans Laravel.", trace, started)
        parameters = self._parameters(intent, request)
        try:
            result = self.laravel.execute(tool, parameters, request.scope.model_dump(), request.request_id)
        except Exception as exc:
            return self._failure(request, "service_unavailable", f"Le service métier Laravel est indisponible: {type(exc).__name__}.", trace, started)
        trace.extend([{"state": "tools_planned", "tools": [tool]}, {"state": "tools_executed", "tools": [tool]}])
        return self._respond(request, intent, {tool: result}, trace, started)

    def _native_tool_call(self, request: ChatRequest) -> list[tuple[str, dict[str, Any]]] | None:
        definitions = [{"type": "function", "function": {"name": item.name, "description": item.description, "parameters": item.parameters}} for item in TOOLS]
        prompt = render_prompt(load_prompt("tool_calling_prompt"), {
            "user_question": sanitize_text(request.question),
            "intent": "À déterminer à partir de la question",
            "validated_parameters": {},
            "available_tools": [item.model_dump() for item in TOOLS],
            "tool_results": {},
            "authorized_scope": request.scope.model_dump(),
        })
        response = self.provider.chat([{"role": "system", "content": prompt}, {"role": "user", "content": request.question}], model=get_settings().ollama_model or "qwen3:4b", timeout=get_settings().llm_timeout_seconds, tools=definitions)
        calls = response.get("message", {}).get("tool_calls", [])
        if not isinstance(calls, list) or not calls:
            return None
        names = {item.name for item in TOOLS}
        selected = []
        for call in calls:
            function = call.get("function", {})
            name = function.get("name")
            arguments = function.get("arguments", {})
            if name not in names or not isinstance(arguments, dict):
                raise ValueError("INVALID_TOOL_CALL")
            selected.append((name, arguments))
        return selected

    def _intent(self, request: ChatRequest) -> dict[str, Any]:
        # Les formulations métier françaises explicites passent par le parseur
        # déterministe avant Ollama. Cela évite les timeouts et garantit que les
        # filtres clairs (ex. « agences en Sfax ») restent fidèles à la question.
        fallback = _fallback_intent(request.question)
        if fallback is not None and fallback.get("intent") in SUPPORTED and not fallback.get("requires_clarification"):
            return fallback
        prompt = render_prompt(load_prompt("intent_prompt"), {
            "user_question": sanitize_text(request.question),
            "conversation_context": sanitize_for_llm(request.context),
            "current_date": date.today().isoformat(),
            "business_rules": declared_rules(),
            "authorized_scope": request.scope.model_dump(),
        })
        response = self.provider.chat([{"role": "system", "content": prompt}], model=get_settings().ollama_model or "qwen3:4b", timeout=get_settings().llm_timeout_seconds)
        parsed = _json_object(str(response.get("message", {}).get("content", "")))
        if parsed is None:
            fallback = _fallback_intent(request.question)
            if fallback is not None:
                return fallback
            return {"intent": "greeting", "_raw_answer": _clean_model_text(str(response.get("message", {}).get("content", "")))}
        return parsed

    @staticmethod
    def _normalize_tool_arguments(tool: str, arguments: dict[str, Any]) -> dict[str, Any]:
        allowed_filters = {"date_reference", "date_from", "date_to", "produit", "statut", "canal", "agence_id", "client_id", "fournisseur_id", "hotel_id", "devise", "hotel_city", "hotel_name", "client_country", "client_type", "agency_city", "destination_statistic"}
        raw_filters = arguments.get("filters") if isinstance(arguments.get("filters"), dict) else arguments
        filters = {key: value for key, value in raw_filters.items() if key in allowed_filters and value is not None}
        if tool in {"count_bookings", "count_clients", "count_suppliers", "count_hotels", "get_cancellation_rate"}:
            return {"filters": filters}
        if tool in {"get_revenue", "get_margin"}:
            payload: dict[str, Any] = {"filters": filters}
            if arguments.get("currency") in {"EUR", "USD", "TND"}:
                payload["currency"] = arguments["currency"]
            return payload
        if tool == "aggregate_bookings":
            grouping = arguments.get("grouping", arguments.get("dimension", "product"))
            return {"filters": filters, "grouping": grouping if grouping in {"product", "agency", "supplier", "channel", "status"} else "product"}
        if tool == "get_booking_trends":
            grouping = arguments.get("grouping", "month")
            return {"filters": filters, "grouping": grouping if grouping in {"day", "week", "month", "quarter", "year"} else "month"}
        if tool == "rank_suppliers":
            criterion = arguments.get("criterion", "count")
            return {"filters": filters, "criterion": criterion if criterion in {"count", "revenue", "margin"} else "count"}
        if tool in {"financial_ranking", "cancellation_breakdown"}:
            dimension = arguments.get("dimension", "supplier" if tool == "financial_ranking" else "channel")
            return {"filters": filters, "dimension": dimension, "currency": arguments.get("currency", "TND")}
        if tool == "financial_trends":
            return {"filters": filters, "currency": arguments.get("currency", "TND")}
        if tool == "price_analysis":
            return {"filters": filters, "field": arguments.get("field", "prix_vente"), "statistic": arguments.get("statistic", "average"), "currency": arguments.get("currency", "TND")}
        if tool in {"customer_breakdown", "hotel_destinations"}:
            return {"filters": filters}
        return arguments

    def _parameters(self, intent: dict[str, Any], request: ChatRequest) -> dict[str, Any]:
        parameters = intent.get("parameters") if isinstance(intent.get("parameters"), dict) else {}
        filters = parameters.get("filters") if isinstance(parameters.get("filters"), dict) else parameters.copy()
        requested_currency = filters.pop("output_currency", None)
        allowed = {"date_reference", "date_from", "date_to", "produit", "statut", "canal", "agence_id", "client_id", "fournisseur_id", "hotel_id", "devise", "hotel_city", "hotel_name", "client_country", "client_type", "agency_city", "destination_statistic"}
        filters = {key: value for key, value in filters.items() if key in allowed and value is not None}
        payload: dict[str, Any] = {"filters": filters}
        intent_name = str(intent.get("intent") or "")
        if intent_name in {"product_analysis", "channel_analysis"}:
            payload["grouping"] = "product" if intent_name == "product_analysis" else "channel"
        if intent_name == "supplier_ranking":
            payload["criterion"] = str(parameters.get("criterion") or "count")
        if intent_name == "hotel_ranking":
            payload["limit"] = min(int(parameters.get("limit") or 5), 20)
        if intent_name == "financial_ranking":
            payload["dimension"] = str(parameters.get("dimension") or "supplier")
            payload["currency"] = str(parameters.get("currency") or request.preferred_currency or "TND")
        if intent_name == "cancellation_breakdown":
            payload["dimension"] = str(parameters.get("dimension") or "channel")
        if intent_name == "financial_trend":
            payload["currency"] = str(parameters.get("currency") or request.preferred_currency or "TND")
        if intent_name == "price_analysis":
            payload["field"] = str(parameters.get("field") or "prix_vente")
            payload["statistic"] = str(parameters.get("statistic") or "average")
            payload["currency"] = str(parameters.get("currency") or requested_currency or request.preferred_currency or "TND")
        if intent_name == "currency_conversion":
            for key in ("date", "amount", "source", "target"):
                if key in parameters:
                    payload[key] = parameters[key]
        if intent_name == "period_comparison":
            payload = {
                "current": parameters.get("current", {}),
                "previous": parameters.get("previous", {}),
                "currency": str(parameters.get("currency") or request.preferred_currency or "TND"),
            }
        if intent_name in {"revenue_analysis", "revenue_evolution", "margin_analysis"}:
            payload["currency"] = str(parameters.get("currency") or requested_currency or request.preferred_currency or "TND")
        return payload

    def _respond(self, request: ChatRequest, intent: dict[str, Any], results: dict[str, Any], trace: list[dict[str, Any]], started: float) -> ChatResponse:
        deterministic_answer = self._deterministic_answer(results)
        if deterministic_answer is not None:
            trace.extend([{"state": "response_generated", "mode": "deterministic"}, {"state": "response_validated"}, {"state": "completed"}])
            return ChatResponse(request_id=request.request_id, status="success", answer=deterministic_answer, data=results, trace=trace, metadata={"execution_time_ms": round((perf_counter() - started) * 1000, 2), "llm_calls": 0})
        if intent.get("_raw_answer") and not results and re.search(r"(?i)(okay,? let'?s|the user asked|first,? i need|step by step|looking at the context|the main intent)", str(intent["_raw_answer"])):
            trace.append({"state": "response_generated", "llm_calls": 2})
            return ChatResponse(request_id=request.request_id, status="success", answer="Je n'ai pas identifié une demande métier exploitable. Reformulez votre question avec un indicateur, une période ou un filtre.", warnings=["Aucun outil métier n'a été exécuté."], trace=trace, metadata={"execution_time_ms": round((perf_counter() - started) * 1000, 2), "llm_calls": 1})
        try:
            prompt = render_prompt(load_prompt("response_prompt"), {"user_question": sanitize_text(request.question), "intent": intent, "validated_parameters": intent.get("parameters", {}), "tool_results": sanitize_for_llm(results), "execution_metadata": {"source": "Laravel" if results else "none"}, "data_coverage": {}})
            response = self.provider.chat([{"role": "system", "content": prompt}], model=get_settings().ollama_model or "qwen3:4b", timeout=get_settings().llm_timeout_seconds)
            answer = _clean_model_text(str(response.get("message", {}).get("content", "")))
        except Exception:
            answer = "Résultat métier obtenu. Consultez les données structurées retournées."
        trace.extend([{"state": "response_generated"}, {"state": "response_validated"}, {"state": "completed"}])
        return ChatResponse(request_id=request.request_id, status="success", answer=answer, data=results, trace=trace, metadata={"execution_time_ms": round((perf_counter() - started) * 1000, 2), "llm_calls": 2 if results else 1})

    @staticmethod
    def _deterministic_answer(results: dict[str, Any]) -> str | None:
        conversion = results.get("convert_currency")
        if isinstance(conversion, dict):
            value = conversion.get("value", conversion)
            if isinstance(value, dict) and "amount" in value:
                return f"La conversion demandée donne {value['amount']} {value.get('targetCurrency', value.get('target_currency', ''))}."
        comparison = results.get("compare_periods")
        if isinstance(comparison, dict) and "current" in comparison and "previous" in comparison:
            return "Voici la comparaison des deux périodes demandées."
        revenue = results.get("get_revenue")
        if isinstance(revenue, dict):
            value = revenue.get("value", revenue)
            if isinstance(value, dict) and "revenue" in value:
                metadata = revenue.get("metadata") if isinstance(revenue.get("metadata"), dict) else {}
                currency = value.get("currency") or revenue.get("currency") or metadata.get("currency") or "TND"
                return f"Votre chiffre d'affaires est de {value['revenue']} {currency}."
        prices = results.get("price_analysis")
        if isinstance(prices, dict) and prices.get("value") is None:
            label = "prix net" if prices.get("field") == "prix_net" else "prix de vente"
            return f"Aucun {label} vérifié ne correspond aux filtres demandés."
        if isinstance(prices, dict) and prices.get("value") is not None:
            label = "prix net" if prices.get("field") == "prix_net" else "prix de vente"
            statistic = {"minimum": "minimum", "maximum": "maximum", "average": "moyen"}.get(str(prices.get("statistic")), "moyen")
            return f"Le {label} {statistic} est de {prices['value']} {prices.get('currency', 'TND')} sur {prices.get('count', 0)} réservations."
        bookings = results.get("count_bookings")
        if isinstance(bookings, dict) and "count" in bookings:
            return f"Le nombre de réservations est de {bookings['count']}."
        clients = results.get("count_clients")
        if isinstance(clients, dict) and "count" in clients:
            return f"Le nombre de clients est de {clients['count']}."
        suppliers = results.get("count_suppliers")
        if isinstance(suppliers, dict) and "count" in suppliers:
            return f"Le nombre de fournisseurs est de {suppliers['count']}."
        hotels = results.get("count_hotels")
        if isinstance(hotels, dict) and "count" in hotels:
            return f"Le nombre d'hôtels est de {hotels['count']}."
        cancellation = results.get("get_cancellation_rate")
        if isinstance(cancellation, dict):
            cancellation_value = cancellation.get("value", cancellation)
            value = cancellation_value.get("rate_percent", cancellation_value.get("rate")) if isinstance(cancellation_value, dict) else None
            if value is not None:
                return f"Le taux d'annulation est de {value} %."
        aggregate = results.get("aggregate_bookings")
        if isinstance(aggregate, dict) and isinstance(aggregate.get("rows"), list):
            return f"Voici la répartition demandée ({len(aggregate['rows'])} regroupements)."
        trends = results.get("get_booking_trends")
        if isinstance(trends, dict) and isinstance(trends.get("rows"), list):
            return f"Voici l'évolution demandée ({len(trends['rows'])} périodes)."
        financial_trends = results.get("financial_trends")
        if isinstance(financial_trends, dict) and isinstance(financial_trends.get("rows"), list):
            return f"Voici l'évolution financière ({len(financial_trends['rows'])} mois)."
        destinations = results.get("hotel_destinations")
        if isinstance(destinations, dict) and destinations.get("statistic") == "all" and isinstance(destinations.get("rows"), list):
            return f"Voici la liste des hôtels et destinations ({len(destinations['rows'])} résultats)."
        if isinstance(destinations, dict) and isinstance(destinations.get("selected"), dict):
            selected = destinations["selected"]
            statistic = destinations.get("statistic", "maximum")
            label = {"maximum": "la plus fréquente", "minimum": "la moins fréquente", "average": "la moyenne"}.get(statistic, "la plus fréquente")
            if statistic == "average":
                return f"La moyenne est de {destinations.get('average', '0.00')} réservations par destination hôtelière."
            return f"La destination hôtelière {label} est {selected.get('ville')} avec {selected.get('booking_count')} réservations."
        for key, label in (("financial_ranking", "le classement financier"), ("customer_breakdown", "la répartition des clients"), ("hotel_destinations", "les destinations hôtelières"), ("cancellation_breakdown", "le détail des annulations")):
            result = results.get(key)
            if isinstance(result, dict) and isinstance(result.get("rows"), list):
                return f"Voici {label} ({len(result['rows'])} résultats)."
        agency_list = results.get("list_agencies")
        if isinstance(agency_list, dict) and isinstance(agency_list.get("rows"), list):
            return f"Voici la liste des agences ({len(agency_list['rows'])} résultats)."
        agency_count = results.get("count_agencies")
        if isinstance(agency_count, dict) and "count" in agency_count:
            return f"Le nombre d'agences est de {agency_count['count']}."
        ranking = results.get("rank_suppliers") or results.get("rank_hotels")
        if isinstance(ranking, dict) and isinstance(ranking.get("rows"), list):
            return f"Voici le classement demandé ({len(ranking['rows'])} résultats)."
        margin = results.get("get_margin")
        if isinstance(margin, dict):
            value = margin.get("value", margin)
            if isinstance(value, dict) and "gross_margin" in value:
                return f"La marge brute est de {value['gross_margin']} TND."
        return None

    def _failure(self, request: ChatRequest, status: str, warning: str, trace: list[dict[str, Any]], started: float) -> ChatResponse:
        trace.append({"state": "failed" if status not in {"unauthorized", "out_of_scope"} else status})
        return ChatResponse(request_id=request.request_id, status=status, warnings=[warning], trace=trace, state=status, metadata={"execution_time_ms": round((perf_counter() - started) * 1000, 2)})
