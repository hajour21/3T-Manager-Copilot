"""Health response schemas."""

from typing import Literal

from pydantic import BaseModel


class HealthResponse(BaseModel):
    name: str
    version: str
    status: Literal["ok"]
    database: Literal["configured", "not_configured"]

