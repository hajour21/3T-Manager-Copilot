from dataclasses import dataclass

from app.schemas import ChatRequest, ChatResponse


@dataclass(frozen=True)
class OrchestrationResult:
    status: str
    reason: str


class Orchestrator:
    """Pipeline boundary. Prompt-dependent intent and tool stages stay disabled until supplied."""

    def run(self, request: ChatRequest) -> ChatResponse:
        return ChatResponse(
            request_id=request.request_id,
            status="service_unavailable",
            warnings=["Orchestrateur métier en préparation: les prompts officiels ne sont pas configurés."],
        )
