from app.schemas.tool_schema import ToolCall
from app.tools.registry import ToolRegistry


def validate_tool_call(call: ToolCall, registry: ToolRegistry) -> None:
    registry.validate(call)
