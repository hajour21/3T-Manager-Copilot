# AI service architecture

FastAPI is the orchestration boundary. It does not connect to PostgreSQL and does not duplicate Laravel financial calculations.

Flow: Laravel authenticates the user and computes scope -> FastAPI validates the internal request -> the future orchestrator uses configured prompts -> allow-listed Laravel tools return verified results -> FastAPI formats the response.

Current operational components: FastAPI, bearer authentication, Ollama provider, Qwen `qwen3:4b`, health endpoint and bounded request context.

Prepared but disabled: official prompt pipeline, semantic orchestration, executable business tools and persistent memory.
