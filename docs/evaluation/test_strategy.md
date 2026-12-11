# Stratégie de test

- Unitaires Python : prompts, configuration, validators, provider, PII.
- Unitaires Laravel : services, modèles, repositories, sécurité.
- Contrats API : auth, chat, health, internal service.
- E2E : `scripts/e2e_smoke.py` avec PostgreSQL, Laravel et FastAPI.
- Évaluation LLM : `evaluation/run_ollama_benchmark.py` puis `evaluation/evaluate.py`.

Les tests garantissent des comportements ciblés ; ils ne prouvent pas que toute question naturelle est comprise.
