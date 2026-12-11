from dataclasses import dataclass
import re
from typing import Any

from app.prompts import clarification_prompt, context_prompt, intent_prompt, response_prompt, system_prompt, tool_calling_prompt, visualization_prompt


@dataclass(frozen=True)
class PromptMetadata:
    name: str
    version: str
    status: str
    variables: tuple[str, ...] = ()
    content: str | None = None


_MODULES = (system_prompt, intent_prompt, clarification_prompt, tool_calling_prompt, response_prompt, visualization_prompt, context_prompt)
_REGISTRY = {
    module.PROMPT_NAME: PromptMetadata(
        module.PROMPT_NAME,
        module.PROMPT_VERSION,
        module.PROMPT_STATUS,
        tuple(dict.fromkeys(re.findall(r"\{\{([a-zA-Z_][a-zA-Z0-9_]*)\}\}", getattr(module, next(name for name in dir(module) if name.endswith("_PROMPT") and name != "PROMPT_NAME"), "") or ""))),
        getattr(module, next(name for name in dir(module) if name.endswith("_PROMPT") and name != "PROMPT_NAME"), None),
    )
    for module in _MODULES
}


def list_prompts() -> list[PromptMetadata]:
    return list(_REGISTRY.values())


def get_prompt_metadata(name: str) -> PromptMetadata:
    try:
        return _REGISTRY[name]
    except KeyError as exc:
        raise KeyError(f"PROMPT_NOT_FOUND: {name}") from exc


def prompt_is_available(name: str) -> bool:
    metadata = get_prompt_metadata(name)
    return metadata.status in {"configured", "validated"} and bool(metadata.content and metadata.content.strip())


def registry_health() -> dict[str, Any]:
    names = [item.name for item in _REGISTRY.values()]
    return {"count": len(names), "unique_names": len(names) == len(set(names)), "configured": [item.name for item in _REGISTRY.values() if prompt_is_available(item.name)]}
