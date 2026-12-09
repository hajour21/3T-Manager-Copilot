# Installation et déploiement

## Prérequis vérifiés

L'environnement local a PHP 8.4.19, Composer 2.11.3, Python 3.11.9, Node.js 24.13.1, npm 11.8.0, Docker 29.10.1 et Git 2.53.0. Laravel utilise PHP ^8.3 et le Dockerfile cible PHP 8.4.

## Mode développement Windows

Laravel peut continuer à utiliser les deux connexions PostgreSQL déjà configurées par `backend/laravel/.env`. Ce mode ne démarre aucun PostgreSQL Docker et ne modifie pas la base existante. Depuis `backend/laravel` :

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan serve --host=127.0.0.1 --port=8000
```

Les migrations Laravel ciblent uniquement la connexion `application`. Ne lancez pas de migration sur `business`.

## Mode autonome Docker

Le Compose utilise deux nouveaux volumes PostgreSQL : un pour l'application et un pour une copie autonome du dataset. Il ne référence pas le serveur PostgreSQL Windows. Le dossier `DATASET_DIR` doit contenir `agencies.csv`, `clients.csv`, `fournisseurs.csv`, `hotels.csv`, `exchange_rates.csv` et `bookings.csv`. Le dataset fourni dans le workspace est monté en lecture seule ; aucun CSV n'est réimporté dans la base existante.

```powershell
Copy-Item .env.example .env
# Remplacer les trois mots de passe locaux et générer APP_KEY.
docker compose build backend
docker compose up -d
docker compose ps
Invoke-WebRequest http://localhost:8080/api/v1/health
```

Le script PostgreSQL initialise les tables dans cet ordre : agences, clients, fournisseurs, hôtels, taux de change, réservations. Les scripts ne sont joués que lors de la création d'un volume neuf. Pour une nouvelle instance isolée, utiliser un nouveau nom de projet ou un nouveau volume ; ne supprimez jamais un volume contenant les données originales.

Les profils optionnels sont `ai` et `ollama` : `docker compose --profile ai up -d` et `docker compose --profile ollama up -d`. Ils ne sont pas requis pour démarrer Laravel. Aucun service Power BI n'est créé : Power BI reste externe.

## Tests et API

```powershell
docker compose exec backend php artisan test
docker compose exec backend php artisan route:list
```

Swagger/OpenAPI et les contrats sont documentés dans `docs/api`. La suite complète doit être exécutée avant toute déclaration de compatibilité PostgreSQL réelle.
