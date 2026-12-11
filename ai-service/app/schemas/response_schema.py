from typing import Any
from pydantic import BaseModel, Field


class StructuredResponse(BaseModel):
    status: str
    answer: str | None = None
    data: dict[str, Any] = Field(default_factory=dict)
    warnings: list[str] = Field(default_factory=list)
