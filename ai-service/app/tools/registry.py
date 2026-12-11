from app.schemas.tool_schema import ToolCall
from app.tools.base_tool import BaseTool


class ToolRegistry:
    def __init__(self, tools: list[BaseTool] | None = None) -> None:
        self._tools = {tool.name: tool for tool in tools or []}

    def names(self) -> list[str]:
        return sorted(self._tools)

    def get(self, name: str) -> BaseTool:
        if name not in self._tools:
            raise KeyError(f"TOOL_NOT_AVAILABLE: {name}")
        return self._tools[name]

    def validate(self, call: ToolCall) -> None:
        self.get(call.name)
