from app.orchestration import Orchestrator
from app.schemas import ChatRequest


class FakeProvider:
    def __init__(self, contents):
        self.contents = iter(contents)

    def chat(self, messages, *, model, timeout, tools=None):
        return {"message": {"content": next(self.contents)}}


class FakeLaravel:
    def __init__(self):
        self.calls = []

    def execute(self, tool, parameters, scope, request_id):
        self.calls.append((tool, parameters, scope, request_id))
        return {"count": 12}


def test_orchestrator_executes_only_registered_business_tool(monkeypatch):
    from app.config import get_settings

    settings = get_settings()
    monkeypatch.setattr(settings, "llm_provider", "ollama")
    monkeypatch.setattr(settings, "ollama_model", "qwen3:4b")
    provider = FakeProvider([
        '{"intent":"booking_analysis","parameters":{"filters":{"statut":"confirmée"}},"requires_clarification":false}',
        "Il y a 12 réservations confirmées.",
    ])
    laravel = FakeLaravel()
    result = Orchestrator(provider=provider, laravel=laravel).run(ChatRequest(request_id="r1", question="Combien de réservations confirmées ?"))
    assert result.status == "success"
    assert result.data == {"count_bookings": {"count": 12}}
    assert laravel.calls[0][0] == "count_bookings"


def test_orchestrator_blocks_ambiguous_request(monkeypatch):
    from app.config import get_settings

    monkeypatch.setattr(get_settings(), "llm_provider", "ollama")
    monkeypatch.setattr(get_settings(), "ollama_model", "qwen3:4b")
    provider = FakeProvider(['{"intent":"supplier_ranking","requires_clarification":true,"ambiguities":["critère"]}'])
    laravel = FakeLaravel()
    result = Orchestrator(provider=provider, laravel=laravel).run(ChatRequest(request_id="r2", question="Quel est le meilleur fournisseur ?"))
    assert result.status == "clarification_required"
    assert laravel.calls == []


def test_booking_question_keeps_city_filter(monkeypatch):
    from app.config import get_settings

    monkeypatch.setattr(get_settings(), "llm_provider", "ollama")
    monkeypatch.setattr(get_settings(), "ollama_model", "qwen3:4b")
    laravel = FakeLaravel()
    result = Orchestrator(provider=FakeProvider(["unused"]), laravel=laravel).run(
        ChatRequest(request_id="r3", question="donne moi le nombre de réservation pour Dubai")
    )
    assert result.status == "success"
    assert laravel.calls[0][0] == "count_bookings"
    assert laravel.calls[0][1]["filters"]["hotel_city"] == "dubai"
    assert laravel.calls[0][1]["filters"]["produit"] == "hotel"


def test_period_is_not_mistaken_for_a_city(monkeypatch):
    from app.config import get_settings

    monkeypatch.setattr(get_settings(), "llm_provider", "ollama")
    monkeypatch.setattr(get_settings(), "ollama_model", "qwen3:4b")
    laravel = FakeLaravel()
    Orchestrator(provider=FakeProvider(["unused"]), laravel=laravel).run(
        ChatRequest(request_id="r4", question="chiffre d'affaires de juin 2026")
    )
    assert "hotel_city" not in laravel.calls[0][1]["filters"]


def test_supplier_question_is_filtered_by_any_hotel_city_and_typo_is_tolerated(monkeypatch):
    from app.config import get_settings

    monkeypatch.setattr(get_settings(), "llm_provider", "ollama")
    monkeypatch.setattr(get_settings(), "ollama_model", "qwen3:4b")
    laravel = FakeLaravel()
    result = Orchestrator(provider=FakeProvider(["unused"]), laravel=laravel).run(
        ChatRequest(request_id="r5", question="quelles sont les fournisseure de Marrakech ?")
    )
    assert result.status == "success"
    assert laravel.calls[0][0] == "rank_suppliers"
    assert laravel.calls[0][1]["criterion"] == "count"
    assert laravel.calls[0][1]["filters"]["hotel_city"] == "marrakech"
    assert laravel.calls[0][1]["filters"]["produit"] == "hotel"


def test_client_count_by_country_uses_a_dedicated_tool(monkeypatch):
    from app.config import get_settings

    monkeypatch.setattr(get_settings(), "llm_provider", "ollama")
    monkeypatch.setattr(get_settings(), "ollama_model", "qwen3:4b")
    laravel = FakeLaravel()
    result = Orchestrator(provider=FakeProvider(["unused"]), laravel=laravel).run(
        ChatRequest(request_id="r6", question="combien de client en tunisie")
    )
    assert result.status == "success"
    assert laravel.calls[0][0] == "count_clients"
    assert laravel.calls[0][1]["filters"]["client_country"] == "tunisie"


def test_supplier_count_does_not_turn_supplier_into_a_city(monkeypatch):
    from app.config import get_settings

    monkeypatch.setattr(get_settings(), "llm_provider", "ollama")
    monkeypatch.setattr(get_settings(), "ollama_model", "qwen3:4b")
    laravel = FakeLaravel()
    result = Orchestrator(provider=FakeProvider(["unused"]), laravel=laravel).run(
        ChatRequest(request_id="r7", question="combien de fournisseurs")
    )
    assert result.status == "success"
    assert laravel.calls[0][0] == "count_suppliers"
    assert "hotel_city" not in laravel.calls[0][1]["filters"]
