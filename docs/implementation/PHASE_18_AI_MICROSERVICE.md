# Phase 18 — Microservice IA FastAPI

## Réalisé

- Création du service isolé `ai-service/`.
- Endpoint public de diagnostic `GET /health`.
- Endpoint interne protégé `POST /internal/v1/chat`.
- Registre initial d’outils métier en lecture seule.
- Validation Pydantic du contrat Laravel/FastAPI.
- Vérification du bearer token technique avec comparaison constante.
- Propagation de `X-Request-Id`.
- Dockerfile non-root et health check.
- Configuration Groq/Ollama par variables d’environnement, sans secret versionné.

## Vérifications réelles

- Python local : non installé (`No installed Python found`).
- Docker : disponible.
- Image `3t-manager-copilot-ai:local` : build réussi.
- Conteneur temporaire : health `200`.
- Endpoint outils sans token : `401`.
- Endpoint outils avec token : `200`, outils read-only confirmés.
- Conteneur local démarré sur `http://127.0.0.1:8100`.

## Limite actuelle

Aucun fournisseur LLM n’est configuré. Le service répond donc `service_unavailable` sans inventer de résultat. L’adaptateur Groq/Ollama et l’exécution des outils Laravel constituent l’étape suivante.

Le modèle Ollama retenu pour l’environnement local est `qwen3:4b`. L’adaptateur Ollama est maintenant actif pour les réponses conversationnelles. Les outils métier Laravel ne sont pas encore exécutés par le modèle.

## Démarrage

```powershell
docker build -t 3t-manager-copilot-ai:local ./ai-service
docker run -d --name 3t-manager-copilot-ai -p 8100:8100 `
  -e AI_SERVICE_TOKEN=change-this-local-token `
  3t-manager-copilot-ai:local
```

Documentation : `http://127.0.0.1:8100/docs`.
