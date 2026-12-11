from typing import Any
from pydantic import BaseModel


class IntentDraft(BaseModel):
    name: str | None = None
    parameters: dict[str, Any] = {}
    confidence: float | None = None
