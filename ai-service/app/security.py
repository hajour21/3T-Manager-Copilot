import secrets

from fastapi import Header, HTTPException, status

from app.config import get_settings


def require_internal_token(
    authorization: str | None = Header(default=None),
    x_internal_token: str | None = Header(default=None),
    x_3t_internal_token: str | None = Header(default=None, alias="X-3T-Internal-Token"),
) -> None:
    expected = get_settings().internal_token
    supplied = x_3t_internal_token.strip() if x_3t_internal_token else ""
    if not supplied and x_internal_token:
        supplied = x_internal_token.strip()
    if not supplied and authorization:
        supplied = authorization.removeprefix("Bearer ").strip()
    if not expected or not supplied or not secrets.compare_digest(supplied, expected):
        raise HTTPException(status_code=status.HTTP_401_UNAUTHORIZED, detail="Invalid internal token")
