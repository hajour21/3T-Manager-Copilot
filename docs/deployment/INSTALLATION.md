# Installation locale

## Pré-requis

Docker Desktop, Ollama, modèle `qwen3:4b` (ou autre modèle configuré), et le dépôt du dataset si l'initialisation de la base métier doit être recréée.

## Lancement

```powershell
cd C:\Users\user\Desktop\3t\3T-Manager-Copilot
Copy-Item .env.example .env
ollama list
ollama pull qwen3:4b
docker compose up -d --build
```

Le frontend est sur `http://127.0.0.1:5173`, Laravel sur `http://127.0.0.1:8080` et FastAPI sur `http://127.0.0.1:8100`. Les credentials de démonstration utilisés par le smoke test sont définis par les variables `THREE_T_E2E_EMAIL` et `THREE_T_E2E_PASSWORD`, pas dans cette documentation.

## Vérification

```powershell
docker compose ps
python scripts/e2e_smoke.py
docker compose logs --tail=100 backend ai-service
```

## Arrêt

```powershell
docker compose down
```

Ne pas utiliser `down -v` sans sauvegarde : cela supprime les volumes de bases du projet.
