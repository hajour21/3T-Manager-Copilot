class AiServiceError(RuntimeError):
    """Base error for controlled AI service failures."""


class PromptNotConfiguredError(AiServiceError):
    pass


class ToolNotAvailableError(AiServiceError):
    pass
