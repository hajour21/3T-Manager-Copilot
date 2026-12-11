import httpx
import re

from app.config import get_settings
from app.prompts.prompt_loader import PromptNotConfiguredError, load_prompt
from app.pii_sanitizer import sanitize_for_llm, sanitize_text
from app.schemas import ChatRequest, ChatResponse, ToolDefinition


TOOLS = [
    ToolDefinition(name="list_agencies", description="Lister les agences via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="count_agencies", description="Compter les agences via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="get_cancellation_rate", description="Taux d'annulation via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="get_booking_trends", description="Tendances de reservations via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="compare_periods", description="Comparer deux périodes via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="convert_currency", description="Conversion monetaire via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="count_bookings", description="Compter les réservations via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="aggregate_bookings", description="Agrégations métier via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="get_revenue", description="Chiffre d’affaires calculé par Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="get_margin", description="Marge calculée par Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="rank_suppliers", description="Classement des fournisseurs via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="rank_hotels", description="Classement des hôtels via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="financial_ranking", description="Classement financier des fournisseurs ou agences via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="customer_breakdown", description="Analyse agrégée des clients par pays et type.", parameters={"type": "object"}),
    ToolDefinition(name="count_clients", description="Compter les clients par pays ou type via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="count_suppliers", description="Compter les fournisseurs via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="count_hotels", description="Compter les hôtels via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="hotel_destinations", description="Destinations des réservations hôtel.", parameters={"type": "object"}),
    ToolDefinition(name="financial_trends", description="Tendances financières mensuelles.", parameters={"type": "object"}),
    ToolDefinition(name="cancellation_breakdown", description="Annulations détaillées par canal ou fournisseur.", parameters={"type": "object"}),
    ToolDefinition(name="generate_visualization", description="Restitution contrôlée d’un résultat Laravel.", parameters={"type": "object"}),
]


def _clean_model_content(content: str) -> str:
    """Remove reasoning markers if the local Ollama build returns them."""
    return re.sub(r"<think>.*?</think>", "", content, flags=re.DOTALL | re.IGNORECASE).strip()


def _ollama_messages(request: ChatRequest) -> list[dict[str, str]]:
    system = load_prompt("system_prompt")
    messages = [{"role": "system", "content": system}]
    for item in sanitize_for_llm(request.context[-12:]):
        role = item.get("role")
        content = item.get("content")
        if role in {"user", "assistant"} and isinstance(content, str) and content.strip():
            messages.append({"role": role, "content": sanitize_text(content[:4000])})
    messages.append({"role": "user", "content": sanitize_text(request.question)})
    return messages


def _answer_with_ollama(request: ChatRequest) -> ChatResponse:
    settings = get_settings()
    model = settings.ollama_model or settings.llm_model or "qwen3:4b"
    base_url = settings.ollama_base_url.rstrip("/")
    try:
        response = httpx.post(
            f"{base_url}/api/chat",
            json={
                "model": model,
                "messages": _ollama_messages(request),
                "stream": False,
                "think": False,
                "options": {"temperature": 0.1, "num_predict": 192},
            },
            timeout=60.0,
        )
        if response.status_code >= 400:
            raise httpx.HTTPError(f"Ollama returned HTTP {response.status_code}")
        payload = response.json()
        content = payload.get("message", {}).get("content")
        if not isinstance(content, str) or not content.strip():
            return ChatResponse(
                request_id=request.request_id,
                status="error",
                warnings=["Ollama a retourné une réponse vide."],
            )
        content = _clean_model_content(content)
        return ChatResponse(
            request_id=request.request_id,
            status="success",
            answer=content.strip(),
            warnings=["Réponse générée par Ollama; les outils métier Laravel ne sont pas encore activés."],
        )
    except (httpx.HTTPError, ValueError) as exc:
        return ChatResponse(
            request_id=request.request_id,
            status="service_unavailable",
            warnings=[f"Ollama est indisponible ou a retourné une réponse invalide: {type(exc).__name__}."],
        )


def answer_chat(request: ChatRequest) -> ChatResponse:
    settings = get_settings()
    configured = bool(
        (settings.llm_provider == "groq" and settings.groq_api_key and settings.llm_model)
        or (settings.llm_provider == "ollama" and settings.ollama_model)
    )
    if configured and settings.llm_provider == "ollama":
        try:
            return _answer_with_ollama(request)
        except PromptNotConfiguredError:
            return ChatResponse(
                request_id=request.request_id,
                status="service_unavailable",
                warnings=["Le System Prompt officiel n'est pas configuré."],
            )
    warning = (
        "Aucun fournisseur LLM n’est configuré. Aucun résultat métier n’a été inventé."
        if not configured
        else f"Le fournisseur {settings.llm_provider} est configuré mais son adaptateur n’est pas encore activé."
    )
    return ChatResponse(request_id=request.request_id, status="service_unavailable", warnings=[warning])
