"""Health and liveness endpoints."""

from fastapi import APIRouter

from app.core.config import get_settings
from app.schemas.health import HealthResponse

router = APIRouter(tags=["health"])


@router.get("/health", response_model=HealthResponse, summary="Health check")
def health() -> HealthResponse:
    """Report the current process health and database configuration state."""
    settings = get_settings()
    database_status = "configured" if settings.database_url else "not_configured"
    return HealthResponse(
        name=settings.app_name,
        version=settings.app_version,
        status="ok",
        database=database_status,
    )
