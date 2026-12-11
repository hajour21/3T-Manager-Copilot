from typing import Any


def bounded_context(messages: list[dict[str, Any]], maximum: int = 12) -> list[dict[str, Any]]:
    return messages[-maximum:]
