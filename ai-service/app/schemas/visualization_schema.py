from typing import Any, Literal
from pydantic import BaseModel, Field


class Visualization(BaseModel):
    type: Literal["bar", "line", "area", "pie", "donut", "table"]
    title: str
    data: list[dict[str, Any]] = Field(default_factory=list)
