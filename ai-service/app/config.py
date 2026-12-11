from functools import lru_cache

from pydantic import Field, field_validator
from pydantic_settings import BaseSettings, SettingsConfigDict


class Settings(BaseSettings):
    model_config = SettingsConfigDict(env_file=".env", env_file_encoding="utf-8", extra="ignore")

    app_name: str = Field("3T Manager Copilot AI Service", alias="APP_NAME")
    app_version: str = Field("0.1.0", alias="APP_VERSION")
    app_env: str = Field("development", alias="APP_ENV")
    debug: bool = Field(False, alias="DEBUG")
    internal_token: str | None = Field(None, alias="AI_SERVICE_TOKEN")
    llm_provider: str | None = Field("ollama", alias="LLM_PROVIDER")
    llm_model: str | None = Field("qwen3:4b", alias="LLM_MODEL")
    groq_api_key: str | None = Field(None, alias="GROQ_API_KEY")
    ollama_base_url: str = Field("http://127.0.0.1:11434", alias="OLLAMA_BASE_URL")
    ollama_model: str | None = Field("qwen3:4b", alias="OLLAMA_MODEL")
    laravel_base_url: str | None = Field(None, alias="LARAVEL_BASE_URL")
    laravel_internal_token: str | None = Field(None, alias="LARAVEL_INTERNAL_TOKEN")
    laravel_timeout_seconds: float = Field(10.0, gt=0, le=60, alias="LARAVEL_TIMEOUT_SECONDS")
    max_context_messages: int = Field(12, ge=0, le=50, alias="AI_MAX_CONTEXT_MESSAGES")
    llm_timeout_seconds: float = Field(60.0, gt=0, le=300, alias="LLM_TIMEOUT_SECONDS")
    llm_max_retries: int = Field(0, ge=0, le=3, alias="LLM_MAX_RETRIES")
    max_tool_calls: int = Field(5, ge=0, le=20, alias="AI_MAX_TOOL_CALLS")
    enable_structured_output: bool = Field(True, alias="AI_ENABLE_STRUCTURED_OUTPUT")
    enable_conversation_memory: bool = Field(True, alias="AI_ENABLE_CONVERSATION_MEMORY")
    enable_visualizations: bool = Field(True, alias="AI_ENABLE_VISUALIZATIONS")
    log_level: str = Field("INFO", alias="AI_LOG_LEVEL")
    cors_origins: list[str] = Field(default_factory=list, alias="CORS_ORIGINS")

    @field_validator("debug", mode="before")
    @classmethod
    def normalize_debug(cls, value: object) -> object:
        if isinstance(value, str) and value.lower() in {"release", "production", "prod", "off"}:
            return False
        if isinstance(value, str) and value.lower() in {"debug", "development", "dev", "on"}:
            return True
        return value

    @field_validator("llm_provider")
    @classmethod
    def normalize_provider(cls, value: str | None) -> str | None:
        return value.strip().lower() if value else value


@lru_cache
def get_settings() -> Settings:
    return Settings()
