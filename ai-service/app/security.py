import secrets

from fastapi import Header, HTTPException, status

from app.config import get_settings


def require_internal_token(authorization: str | None = Header(default=None)) -> None:
    expected = get_settings().internal_token
    supplied = authorization.removeprefix("Bearer ").strip() if authorization else ""
    if not expected or not supplied or not secrets.compare_digest(supplied, expected):
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Invalid internal token")
