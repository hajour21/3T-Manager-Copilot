from typing import Any


class ConversationStore:
    """Request-scoped adapter. It deliberately does not persist data in PostgreSQL."""

    def load(self, conversation_id: str | None) -> list[dict[str, Any]]:
        return []
