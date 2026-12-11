import pytest

from app.prompts.prompt_loader import available_prompts, load_prompt


def test_system_prompt_is_configured_and_others_pending():
    prompts = available_prompts()
    assert len(prompts) == 7
    assert sum(item["available"] for item in prompts) == 7
    assert next(item for item in prompts if item["name"] == "system_prompt")["available"] is True
    assert next(item for item in prompts if item["name"] == "intent_prompt")["available"] is True
    assert next(item for item in prompts if item["name"] == "clarification_prompt")["available"] is True
    assert next(item for item in prompts if item["name"] == "tool_calling_prompt")["available"] is True
    assert next(item for item in prompts if item["name"] == "response_prompt")["available"] is True
    assert next(item for item in prompts if item["name"] == "visualization_prompt")["available"] is True
    assert next(item for item in prompts if item["name"] == "context_prompt")["available"] is True


def test_intent_prompt_exposes_dynamic_variables():
    intent = next(item for item in available_prompts() if item["name"] == "intent_prompt")
    assert "user_question" in intent["variables"]
    assert "authorized_scope" in intent["variables"]


def test_unknown_prompt_is_rejected():
    with pytest.raises(KeyError):
        load_prompt("unknown_prompt")
