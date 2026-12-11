# 3T Manager Copilot — Microservice IA

Service FastAPI interne dédié à l’orchestration de l’agent IA. Il ne se connecte pas à PostgreSQL et ne calcule aucune métrique métier : les outils métier seront exécutés par Laravel.

```powershell
cd ai-service
py -m venv .venv
.\.venv\Scripts\Activate.ps1
pip install -r requirements-dev.txt
Copy-Item .env.example .env
uvicorn app.main:app --host 127.0.0.1 --port 8100 --reload
```

Documentation : `http://127.0.0.1:8100/docs`.

Les endpoints `/internal/v1/*` exigent `Authorization: Bearer <AI_SERVICE_TOKEN>`. Ollama utilise `qwen3:4b` par défaut. Si Ollama est arrêté, le service répond `service_unavailable`. Les outils Laravel et les calculs métier restent à brancher.
