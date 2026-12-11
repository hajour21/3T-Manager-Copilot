import pytest

from app.prompts.prompt_renderer import PromptRenderError, render_prompt
from app.validators.numerical_validator import validate_decimal


def test_renderer_rejects_missing_variables():
    with pytest.raises(PromptRenderError, match="PROMPT_VARIABLE_MISSING"):
        render_prompt("Question: {{user_question}}", {})


def test_decimal_validator_preserves_decimal_value():
    assert str(validate_decimal("12.3400")) == "12.3400"
