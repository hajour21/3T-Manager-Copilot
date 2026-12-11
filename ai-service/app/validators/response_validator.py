from typing import Any


def validate_response(payload: dict[str, Any]) -> dict[str, Any]:
    if not isinstance(payload, dict) or "status" not in payload:
        raise ValueError("RESPONSE_INVALID")
    return payload
