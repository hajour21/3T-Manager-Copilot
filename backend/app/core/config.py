"""Typed application settings loaded from environment variables."""

from functools import lru_cache

from pydantic import Field, field_validator
from pydantic_settings import BaseSettings, SettingsConfigDict


class Settings(BaseSettings):
    """Central configuration for the backend."""

    model_config = SettingsConfigDict(
        env_file=".env", env_file_encoding="utf-8", extra="ignore", case_sensitive=False
    )

    app_name: str = Field(default="3T Manager Copilot API", alias="APP_NAME")
    app_env: str = Field(default="development", alias="APP_ENV")
    app_version: str = Field(default="0.1.0", alias="APP_VERSION")
    debug: bool = Field(default=False, alias="DEBUG")
    api_prefix: str = Field(default="/api/v1", alias="API_PREFIX")
    database_url: str | None = Field(default=None, alias="DATABASE_URL")
    database_readonly_url: str | None = Field(default=None, alias="DATABASE_READONLY_URL")
    database_connect_timeout: int = Field(default=5, gt=0, alias="DATABASE_CONNECT_TIMEOUT")
    sql_statement_timeout_ms: int = Field(default=30000, gt=0, alias="SQL_STATEMENT_TIMEOUT_MS")
    sql_max_rows: int = Field(default=10000, gt=0, alias="SQL_MAX_ROWS")
    cors_origins: list[str] = Field(
        default_factory=lambda: ["http://localhost:3000", "http://localhost:5173"],
        alias="CORS_ORIGINS",
    )
    log_level: str = Field(default="INFO", alias="LOG_LEVEL")
    llm_provider: str | None = Field(default=None, alias="LLM_PROVIDER")
    llm_model: str | None = Field(default=None, alias="LLM_MODEL")
    groq_api_key: str | None = Field(default=None, alias="GROQ_API_KEY")
    ollama_base_url: str | None = Field(default="http://localhost:11434", alias="OLLAMA_BASE_URL")
    ollama_model: str | None = Field(default=None, alias="OLLAMA_MODEL")
    gemini_api_key: str | None = Field(default=None, alias="GEMINI_API_KEY")
    powerbi_enabled: bool = Field(default=False, alias="POWERBI_ENABLED")
    auth_enabled: bool = Field(default=False, alias="AUTH_ENABLED")

    @field_validator("api_prefix")
    @classmethod
    def normalize_api_prefix(cls, value: str) -> str:
        """Ensure API prefixes have a leading slash and no trailing slash."""
        normalized = value.strip()
        if not normalized.startswith("/"):
            raise ValueError("API_PREFIX must start with '/'")
        return normalized.rstrip("/") or "/"


@lru_cache
def get_settings() -> Settings:
    """Return one cached settings instance for the process."""
    return Settings()

