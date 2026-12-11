from typing import Any

from app.config import get_settings
from app.providers.base_provider import BaseProvider
from app.providers.ollama_provider import OllamaProvider


def get_provider() -> BaseProvider:
    settings = get_settings()
    if settings.llm_provider == "ollama":
        return OllamaProvider(settings.ollama_base_url)
    raise ValueError(f"LLM_PROVIDER_UNSUPPORTED: {settings.llm_provider}")


def chat(messages: list[dict[str, str]]) -> dict[str, Any]:
    settings = get_settings()
    model = settings.ollama_model or settings.llm_model
    if not model:
        raise ValueError("LLM_MODEL_NOT_CONFIGURED")
    return get_provider().chat(messages, model=model, timeout=60.0)
