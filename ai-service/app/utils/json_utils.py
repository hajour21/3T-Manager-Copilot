import json
from typing import Any


def safe_json(value: Any) -> str:
    return json.dumps(value, ensure_ascii=False, default=str)
