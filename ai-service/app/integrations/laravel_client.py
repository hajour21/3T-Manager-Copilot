import base64
import hashlib
import hmac
import json

import httpx


class LaravelClient:
    """Read-only gateway to Laravel's authenticated internal tool API."""

    def __init__(self, base_url: str | None, token: str | None, timeout: float = 10.0) -> None:
        self.base_url = (base_url or "").rstrip("/")
        self.token = token
        self.timeout = timeout

    def execute(self, tool: str, parameters: dict, scope: dict, request_id: str) -> dict:
        if not self.base_url or not self.token:
            raise RuntimeError("LARAVEL_NOT_CONFIGURED")
        encoded = base64.b64encode(json.dumps(scope, ensure_ascii=False, separators=(",", ":")).encode()).decode()
        signature = hmac.new(self.token.encode(), encoded.encode(), hashlib.sha256).hexdigest()
        response = httpx.post(
            f"{self.base_url}/internal/v1/tools/{tool}/execute",
            headers={"Authorization": f"Bearer {self.token}", "Accept": "application/json", "Content-Type": "application/json", "X-Request-Id": request_id, "X-3T-Scope": encoded, "X-3T-Scope-Signature": signature},
            json={"parameters": parameters},
            timeout=self.timeout,
        )
        if response.status_code >= 400:
            raise RuntimeError(f"LARAVEL_HTTP_{response.status_code}")
        try:
            payload = response.json()
        except ValueError as exc:
            raise RuntimeError("LARAVEL_INVALID_JSON_RESPONSE") from exc
        if not isinstance(payload, dict) or payload.get("status") != "success":
            raise RuntimeError("LARAVEL_INVALID_TOOL_RESPONSE")
        return payload.get("data", {}) if isinstance(payload.get("data", {}), dict) else {"value": payload["data"]}
