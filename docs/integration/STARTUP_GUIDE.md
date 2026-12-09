# Démarrage

## Backend

```powershell
cd backend/laravel
Copy-Item .env.example .env
php artisan key:generate
# renseigner DB_USERNAME/DB_PASSWORD et BUSINESS_DB_USERNAME/BUSINESS_DB_PASSWORD
# exécuter les migrations techniques uniquement après validation de la base application
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
```

Activer `AUTH_ENABLED=true` après configuration PostgreSQL. Ne jamais utiliser `migrate:fresh`, `migrate:refresh` ou `db:wipe`.

## Frontend

```powershell
cd frontend
npm install
npm run dev -- --host 0.0.0.0
```

Le frontend utilise par défaut `http://localhost:8000/api/v1`. Si le port 5173 est déjà utilisé, arrêter l’ancien processus Vite ou utiliser le port indiqué par Vite.

## Limites

Le service FastAPI est absent et n’empêche pas le démarrage Laravel/React. Le dashboard nécessite une connexion PostgreSQL réelle pour afficher des indicateurs.
