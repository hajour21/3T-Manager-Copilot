"""Remove common personal and security data before sending prompts to Ollama."""

import re
from typing import Any

_EMAIL = re.compile(r"\b[\w.+-]+@[\w-]+(?:\.[\w-]+)+\b", re.IGNORECASE)
_PHONE = re.compile(r"(?<!\w)(?:\+?\d[\d .()/-]{7,}\d)(?!\w)")
_UUID = re.compile(r"\b[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\b", re.IGNORECASE)
_SECRET = re.compile(r"\b(?:password|mot de passe|token|api[-_ ]?key|secret)\s*[:=]\s*[^\s,;]+", re.IGNORECASE)
_CLIENT_FIELD = re.compile(r"\b(?:nom\s+du\s+client|client\s+name|customer\s+name|email\s+client|telephone\s+client|t[ée]l[ée]phone\s+client)\s*[:=]\s*([^,;\n]+)", re.IGNORECASE)


def sanitize_text(value: str) -> str:
    value = _SECRET.sub("[DONNEE_SECURITE_REDACTEE]", value)
    value = _EMAIL.sub("[EMAIL_REDACTE]", value)
    value = _PHONE.sub("[TELEPHONE_REDACTE]", value)
    value = _UUID.sub("[IDENTIFIANT_REDACTE]", value)
    return _CLIENT_FIELD.sub(lambda match: match.group(0).split(":", 1)[0] + ": [CLIENT_REDACTE]", value)


def sanitize_for_llm(value: Any) -> Any:
    if isinstance(value, str):
        return sanitize_text(value)
    if isinstance(value, list):
        return [sanitize_for_llm(item) for item in value]
    if isinstance(value, dict):
        sanitized: dict[Any, Any] = {}
        for key, item in value.items():
            if str(key).casefold() in {"password", "token", "api_key", "secret", "client_id"}:
                sanitized[key] = "[DONNEE_REDACTEE]"
            else:
                sanitized[key] = sanitize_for_llm(item)
        return sanitized
    return value
