from abc import ABC, abstractmethod
from typing import Any


class ProviderError(RuntimeError):
    pass


class BaseProvider(ABC):
    @abstractmethod
    def chat(self, messages: list[dict[str, str]], *, model: str, timeout: float, tools: list[dict[str, Any]] | None = None) -> dict[str, Any]:
        raise NotImplementedError

    @abstractmethod
    def available(self, *, model: str, timeout: float) -> bool:
        raise NotImplementedError
