# API FastAPI

`GET /health` retourne la configuration du provider et l'état du registre de prompts. `POST /internal/v1/chat` reçoit le schéma `ChatRequest` et retourne `ChatResponse`. `GET /internal/v1/tools` retourne les outils déclarés. Les routes internes nécessitent `AI_SERVICE_TOKEN`.
