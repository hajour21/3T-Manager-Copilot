from typing import Any
from pydantic import BaseModel, Field


class ConversationContext(BaseModel):
    conversation_id: str | None = None
    messages: list[dict[str, Any]] = Field(default_factory=list)
    pending_clarification: dict[str, Any] | None = None
