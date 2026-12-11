from abc import ABC, abstractmethod
from typing import Any


class BaseTool(ABC):
    name: str
    description: str
    read_only: bool = True

    @abstractmethod
    def execute(self, arguments: dict[str, Any], scope: dict[str, Any]) -> dict[str, Any]:
        raise NotImplementedError
