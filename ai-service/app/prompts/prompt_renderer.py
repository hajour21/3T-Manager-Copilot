import json
import re
from typing import Any


_VARIABLE = re.compile(r"\{\{([a-zA-Z_][a-zA-Z0-9_]*)\}\}")


class PromptRenderError(ValueError):
    pass


def render_prompt(template: str, variables: dict[str, Any]) -> str:
    if not template or not template.strip():
        raise PromptRenderError("PROMPT_EMPTY")

    def replace(match: re.Match[str]) -> str:
        name = match.group(1)
        if name not in variables:
            raise PromptRenderError(f"PROMPT_VARIABLE_MISSING: {name}")
        value = variables[name]
        return value if isinstance(value, str) else json.dumps(value, ensure_ascii=False, default=str)

    rendered = _VARIABLE.sub(replace, template)
    if _VARIABLE.search(rendered):
        raise PromptRenderError("PROMPT_UNRESOLVED_VARIABLE")
    return rendered
