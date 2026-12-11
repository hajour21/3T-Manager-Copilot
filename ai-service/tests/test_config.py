from app.config import Settings


def test_qwen_is_default_model():
    settings = Settings(AI_SERVICE_TOKEN="test-token")
    assert settings.ollama_model == "qwen3:4b"
