from app.prompts.prompt_registry import get_prompt_metadata, list_prompts, prompt_is_available


class PromptNotConfiguredError(RuntimeError):
    pass


def load_prompt(name: str, expected_version: str | None = None) -> str:
    metadata = get_prompt_metadata(name)
    if expected_version and metadata.version != expected_version:
        raise PromptNotConfiguredError(f"PROMPT_VERSION_MISMATCH: {name}")
    if not prompt_is_available(name):
        raise PromptNotConfiguredError("PROMPT_NOT_CONFIGURED: The requested prompt has not been configured.")
    return metadata.content or ""


def available_prompts() -> list[dict[str, object]]:
    return [metadata.__dict__ | {"available": prompt_is_available(metadata.name)} for metadata in list_prompts()]
