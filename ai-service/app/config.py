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
    llm_provider: str | None = Field(None, alias="LLM_PROVIDER")
    llm_model: str | None = Field(None, alias="LLM_MODEL")
    groq_api_key: str | None = Field(None, alias="GROQ_API_KEY")
    ollama_base_url: str = Field("http://127.0.0.1:11434", alias="OLLAMA_BASE_URL")
    ollama_model: str | None = Field(None, alias="OLLAMA_MODEL")
    max_context_messages: int = Field(12, ge=0, le=50, alias="AI_MAX_CONTEXT_MESSAGES")
    cors_origins: list[str] = Field(default_factory=list, alias="CORS_ORIGINS")

    @field_validator("llm_provider")
    @classmethod
    def normalize_provider(cls, value: str | None) -> str | None:
        return value.strip().lower() if value else value


@lru_cache
def get_settings() -> Settings:
    return Settings()
