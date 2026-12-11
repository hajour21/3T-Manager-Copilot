from typing import Any

from app.schemas.tool_schema import ToolCall, ToolResult
from app.tools.registry import ToolRegistry


class ToolExecutor:
    def __init__(self, registry: ToolRegistry) -> None:
        self.registry = registry

    def execute(self, call: ToolCall, scope: dict[str, Any]) -> ToolResult:
        self.registry.validate(call)
        result = self.registry.get(call.name).execute(call.arguments, scope)
        return ToolResult(tool_name=call.name, status="success", data=result)
