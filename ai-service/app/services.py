from app.config import get_settings
from app.schemas import ChatRequest, ChatResponse, ToolDefinition


TOOLS = [
    ToolDefinition(name="count_bookings", description="Compter les réservations via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="aggregate_bookings", description="Agrégations métier via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="get_revenue", description="Chiffre d’affaires calculé par Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="get_margin", description="Marge calculée par Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="rank_suppliers", description="Classement des fournisseurs via Laravel.", parameters={"type": "object"}),
    ToolDefinition(name="generate_visualization", description="Restitution contrôlée d’un résultat Laravel.", parameters={"type": "object"}),
]


def answer_chat(request: ChatRequest) -> ChatResponse:
    settings = get_settings()
    configured = bool(
        (settings.llm_provider == "groq" and settings.groq_api_key and settings.llm_model)
        or (settings.llm_provider == "ollama" and settings.ollama_model)
    )
    warning = (
        "Aucun fournisseur LLM n’est configuré. Aucun résultat métier n’a été inventé."
        if not configured
        else f"Le fournisseur {settings.llm_provider} est configuré mais son adaptateur n’est pas encore activé."
    )
    return ChatResponse(request_id=request.request_id, status="service_unavailable", warnings=[warning])
