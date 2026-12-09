# Phase 01 — Initialisation du backend FastAPI

> Statut : squelette initial conservé comme futur microservice IA. Cette phase est supersédée comme backend principal par l’architecture Laravel décrite dans `docs/architecture/ARCHITECTURE.md`.

## Audit préalable

Aucun rapport d’audit initial n’a été trouvé dans la répo clonée ni dans le dossier de travail. La répo contenait uniquement `README.md` avant cette phase. Cette absence est conservée comme contrainte de départ.

## Fichiers et composants ajoutés

- Application FastAPI dans `backend/app/main.py` avec factory `create_app`.
- Configuration centralisée typée dans `backend/app/core/config.py`.
- Routes `/` et `/api/v1/health`, documentation OpenAPI sur `/docs` et `/redoc`.
- CORS avec liste d’origines explicitement configurée.
- Gestionnaires globaux pour erreurs de validation et erreurs inattendues.
- Squelette des couches database, models, schemas, repositories, services, security, visualization et ai.
- Dépendances runtime et développement versionnées.
- `.env.example`, `.gitignore`, `Dockerfile` et documentation racine.
- Tests de démarrage, routes, configuration et validation.

## Commandes

Windows PowerShell :

```powershell
py -3.11 -m venv .venv
.\.venv\Scripts\Activate.ps1
cd backend
python -m pip install -r requirements-dev.txt
python -m pytest
python -m uvicorn app.main:app --reload
```

Linux/macOS :

```bash
python3.11 -m venv .venv
source .venv/bin/activate
cd backend
python -m pip install -r requirements-dev.txt
python -m pytest
python -m uvicorn app.main:app --reload
```

## Résultats

Les tests doivent être exécutés après installation des dépendances avec `python -m pytest backend/tests`. Aucun script de migration et aucune table PostgreSQL ne sont utilisés par cette phase.
