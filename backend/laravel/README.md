# 3T Manager Copilot — Laravel API

Backend métier Laravel 13 pour les API REST, l’authentification, les conversations et les calculs déterministes.

Le dossier `backend/app/` à la racine du dépôt reste le squelette FastAPI réservé au futur service IA. Pour préserver ces fichiers existants, l’application Laravel initialisée pendant la Mission 01 se trouve dans `backend/laravel/`.

## Commandes Windows PowerShell

```powershell
Copy-Item .env.example .env
php artisan key:generate
php artisan route:list --path=api
php artisan test
vendor\bin\pint --test
```

Les routes initiales sont `/api/v1/health` et `/api/v1/capabilities`. Elles ne nécessitent aucune connexion à la base métier.

## Données métier

La connexion `business` cible la base PostgreSQL existante avec un compte qui devra être limité à la lecture. Aucune migration Laravel ne doit être appliquée à ses six tables métier.

