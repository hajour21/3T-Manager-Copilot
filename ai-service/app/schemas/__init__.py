"""Public API schemas and extension schemas."""

from typing import Any, Literal

from pydantic import BaseModel, Field, field_validator


ChatStatus = Literal["success", "clarification_required", "no_data", "out_of_scope", "unauthorized", "service_unavailable", "error"]


class Scope(BaseModel):
    user_id: int | None = None
    role: str | None = None
    agency_ids: list[int] | None = None


class ChatRequest(BaseModel):
    request_id: str = Field(min_length=1, max_length=100)
    question: str = Field(min_length=1, max_length=4000)
    conversation_id: str | None = Field(default=None, max_length=100)
    context: list[dict[str, Any]] = Field(default_factory=list, max_length=12)
    period: dict[str, Any] | None = None
    preferred_currency: Literal["EUR", "USD", "TND"] | None = None
    visualization: Literal["auto", "table", "chart", "none"] = "auto"
    scope: Scope = Field(default_factory=Scope)
    clarification_response: str | None = Field(default=None, max_length=1000)

    @field_validator("question")
    @classmethod
    def question_not_blank(cls, value: str) -> str:
        if not value.strip():
            raise ValueError("question must not be blank")
        return value.strip()


class ChatResponse(BaseModel):
    request_id: str
    status: ChatStatus
    answer: str | None = None
    data: dict[str, Any] = Field(default_factory=dict)
    clarification: dict[str, Any] | None = None
    warnings: list[str] = Field(default_factory=list)
    trace: list[dict[str, Any]] = Field(default_factory=list)


class ToolDefinition(BaseModel):
    name: str
    description: str
    read_only: bool = True
    parameters: dict[str, Any]
