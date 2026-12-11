# 3T Manager Copilot

## Demarrage local fonctionnel (Windows)

Lancez tous les services avec PowerShell depuis la racine :

```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\start-local.ps1
```

Le demarrage utilise deux ports Laravel pour eviter le blocage des appels internes IA sous Windows :

- frontend : http://127.0.0.1:5173
- Laravel public : http://127.0.0.1:8080
- Laravel interne outils : http://127.0.0.1:8081
- FastAPI IA : http://127.0.0.1:8101
- Ollama : http://127.0.0.1:11434

Compte de demonstration : `admin.demo@3t.local` / `3T-Demo-Admin-2026!`.

# 3T Manager Copilot

Plateforme de pilotage 3T composée de :

- frontend React, TypeScript, Vite, Tailwind CSS et Recharts ;
- backend métier Laravel, Eloquent et Laravel Sanctum ;
- microservice FastAPI dédié à l’orchestration IA, aux prompts, au tool calling et aux fournisseurs Groq/Ollama ;
- PostgreSQL 17 et Power BI pour les usages analytiques.

Le backend Laravel sera l’unique point d’entrée REST métier. Les calculs et règles métier resteront en PHP ; FastAPI appellera des API internes Laravel sécurisées sans les dupliquer.

## État actuel

La répo est au début de son initialisation. Aucun projet Laravel, frontend React, Docker Compose, schéma PostgreSQL ou template Google Stitch n’est actuellement présent dans cette répo. Le dossier `backend/` contient un squelette FastAPI initial ; il est conservé et réservé au futur microservice IA.

La documentation d’architecture et le plan de mise en œuvre sont dans [`docs/architecture/ARCHITECTURE.md`](docs/architecture/ARCHITECTURE.md) et [`docs/implementation/PLAN_BACKEND_LARAVEL.md`](docs/implementation/PLAN_BACKEND_LARAVEL.md).

## Règles de données

- La base existante `3t_manager_copilot` et ses six tables métier sont la source de vérité.
- Aucune table métier existante ne doit être recréée par une migration Laravel.
- L’accès Laravel aux tables métier sera strictement en lecture seule.
- Les tables applicatives `users`, `conversations` et `messages` auront des migrations séparées.
- Les vues analytiques PostgreSQL destinées à Power BI seront conçues après inventaire du schéma réel.

## Démarrage rapide

### Windows PowerShell

```powershell
cd backend
py -3.11 -m venv .venv
.\.venv\Scripts\Activate.ps1
python -m pip install -r requirements-dev.txt
Copy-Item ..\.env.example .env
python -m uvicorn app.main:app --reload
```

### Linux/macOS

```bash
cd backend
python3.11 -m venv .venv
source .venv/bin/activate
python -m pip install -r requirements-dev.txt
cp ../.env.example .env
python -m uvicorn app.main:app --reload
```

Documentation interactive : http://127.0.0.1:8000/docs

Tests : `python -m pytest` depuis `backend`.

## Docker et backend Laravel

Le backend Laravel se trouve dans `backend/laravel`. Pour un environnement autonome, copiez `.env.example` vers `.env`, remplacez les mots de passe locaux, fournissez une clé Laravel et lancez `docker compose up -d`. Le Compose crée des volumes PostgreSQL séparés pour l'application et pour un dataset métier autonome ; il ne touche pas à PostgreSQL installé sur Windows.

Le dossier de seed est configurable par `DATASET_DIR` et doit contenir les six CSV documentés dans [docs/deployment/INSTALLATION.md](docs/deployment/INSTALLATION.md). Le backend utilise la connexion `application` pour les migrations techniques et la connexion `business` en lecture seule pour les tables métier.

Vérification : `docker compose config --quiet`, puis `docker compose build backend` et `docker compose up -d` lorsque Docker Desktop est démarré. Les profils `ai` et `ollama` sont optionnels. Power BI reste un service externe.
