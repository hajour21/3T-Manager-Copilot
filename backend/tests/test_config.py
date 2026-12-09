import pytest
from pydantic import ValidationError

from app.core.config import Settings


def test_configuration_loads_defaults():
    settings = Settings(_env_file=None)
    assert settings.app_name == "3T Manager Copilot API"
    assert settings.database_url is None


def test_invalid_timeout_is_rejected():
    with pytest.raises(ValidationError):
        Settings(_env_file=None, DATABASE_CONNECT_TIMEOUT=0)


def test_invalid_api_prefix_is_rejected():
    with pytest.raises(ValidationError):
        Settings(_env_file=None, API_PREFIX="api/v1")

