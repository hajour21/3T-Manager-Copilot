import re
from typing import Any

import httpx

from app.providers.base_provider import BaseProvider, ProviderError


class OllamaProvider(BaseProvider):
    def __init__(self, base_url: str) -> None:
        self.base_url = base_url.rstrip("/")

    def chat(self, messages: list[dict[str, str]], *, model: str, timeout: float, tools: list[dict[str, Any]] | None = None) -> dict[str, Any]:
        try:
            payload: dict[str, Any] = {
                "model": model,
                "messages": messages,
                "stream": False,
                "think": False,
                "options": {"temperature": 0.1, "num_predict": 192},
            }
            if tools:
                payload["tools"] = tools
            response = httpx.post(f"{self.base_url}/api/chat", json=payload, timeout=timeout)
            if response.status_code >= 400:
                raise httpx.HTTPError(f"Ollama returned HTTP {response.status_code}")
            payload = response.json()
            content = payload.get("message", {}).get("content")
            if not isinstance(content, str) or not content.strip():
                raise ProviderError("OLLAMA_EMPTY_RESPONSE")
            payload["message"]["content"] = re.sub(r"<think>.*?</think>", "", content, flags=re.DOTALL | re.IGNORECASE).strip()
            return payload
        except (httpx.HTTPError, ValueError) as exc:
            raise ProviderError("OLLAMA_UNAVAILABLE") from exc

    def available(self, *, model: str, timeout: float) -> bool:
        try:
            response = httpx.get(f"{self.base_url}/api/tags", timeout=timeout)
            response.raise_for_status()
            return any(item.get("name") == model for item in response.json().get("models", []))
        except (httpx.HTTPError, ValueError):
            return False
