"""SQLAlchemy engine construction."""

from sqlalchemy import create_engine
from sqlalchemy.engine import Engine

from app.core.config import Settings


def create_database_engine(settings: Settings) -> Engine | None:
    """Create an engine only when a database URL is configured."""
    if not settings.database_url:
        return None
    return create_engine(
        settings.database_url,
        connect_args={"connect_timeout": settings.database_connect_timeout},
        pool_pre_ping=True,
    )

