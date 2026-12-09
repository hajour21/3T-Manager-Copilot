from time import perf_counter
from uuid import uuid4

from fastapi import FastAPI, Request
from fastapi.middleware.cors import CORSMiddleware

from app.config import get_settings
from app.routes import router


def create_app() -> FastAPI:
    settings = get_settings()
    application = FastAPI(title="3T Manager Copilot AI Service", version=settings.app_version, docs_url="/docs")
    application.add_middleware(CORSMiddleware, allow_origins=settings.cors_origins, allow_credentials=False, allow_methods=["GET", "POST"], allow_headers=["*"])

    @application.middleware("http")
    async def request_context(request: Request, call_next):
        request_id = request.headers.get("X-Request-Id", str(uuid4()))
        started = perf_counter()
        response = await call_next(request)
        response.headers["X-Request-Id"] = request_id
        response.headers["X-Execution-Time-Ms"] = str(round((perf_counter() - started) * 1000, 2))
        return response

    application.include_router(router)
    return application


app = create_app()
