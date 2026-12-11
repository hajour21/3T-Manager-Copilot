from fastapi import APIRouter, Depends

from app.config import get_settings
from app.schemas import ChatRequest, ChatResponse
from app.security import require_internal_token
from app.services import TOOLS, answer_chat
from app.prompts.prompt_registry import registry_health
from app.orchestration import Orchestrator

router = APIRouter()


@router.get("/", tags=["system"])
def root() -> dict[str, str]:
    return {"name": get_settings().app_name, "status": "ok", "service": "ai"}


@router.get("/health", tags=["system"])
def health() -> dict[str, str | bool]:
    settings = get_settings()
    provider_configured = bool(settings.llm_provider and (settings.ollama_model if settings.llm_provider == "ollama" else settings.llm_model))
    return {"name": settings.app_name, "version": settings.app_version, "status": "ok", "provider_configured": provider_configured, "prompts_configured": bool(registry_health()["configured"])}


@router.get("/internal/v1/tools", dependencies=[Depends(require_internal_token)], tags=["internal"])
def tools() -> dict[str, object]:
    return {"tools": [tool.model_dump() for tool in TOOLS]}


@router.post("/internal/v1/chat", response_model=ChatResponse, dependencies=[Depends(require_internal_token)], tags=["internal"])
def chat(request: ChatRequest) -> ChatResponse:
    return Orchestrator().run(request)
