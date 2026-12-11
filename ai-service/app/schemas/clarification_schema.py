from typing import Any
from pydantic import BaseModel, Field


class Clarification(BaseModel):
    question: str
    options: list[dict[str, Any]] = Field(default_factory=list)
    reason: str | None = None
