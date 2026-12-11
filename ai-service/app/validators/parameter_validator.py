from typing import Any


def validate_parameters(parameters: dict[str, Any]) -> dict[str, Any]:
    if not isinstance(parameters, dict):
        raise ValueError("PARAMETERS_INVALID")
    return parameters
