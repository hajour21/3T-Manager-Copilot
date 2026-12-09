"""Root endpoint."""

from fastapi import APIRouter

from app.core.config import get_settings

router = APIRouter(tags=["root"])


@router.get("/", summary="API root")
def root() -> dict[str, str]:
    """Return basic application identity."""
    settings = get_settings()
    return {"name": settings.app_name, "version": settings.app_version, "status": "ok"}

