"""Database session helpers."""

from collections.abc import Generator

from sqlalchemy.orm import Session, sessionmaker

from app.core.config import get_settings
from app.database.connection import create_database_engine

_engine = create_database_engine(get_settings())
SessionLocal = sessionmaker(bind=_engine, autoflush=False, autocommit=False) if _engine else None


def get_db() -> Generator[Session, None, None]:
    """Yield a database session when the application has a configured database."""
    if SessionLocal is None:
        raise RuntimeError("DATABASE_URL is not configured")
    session = SessionLocal()
    try:
        yield session
    finally:
        session.close()

