# Phase 01 — Initialisation du backend PHP Laravel

## Résultat

Le socle Laravel est initialisé dans `backend/laravel/` avec Laravel Framework `13.45.0`, application skeleton `13.11.0`, PHP `8.4.19` et Composer `2.11.3`.

Le dossier `backend/app/` existait déjà et contient le squelette FastAPI de la phase précédente. Pour respecter la consigne de préservation, aucun fichier FastAPI n’a été écrasé ou déplacé. Laravel est donc temporairement isolé dans `backend/laravel/`.

## Audit consulté

Avant toute modification, les fichiers suivants ont été consultés :

- `docs/audit/INITIAL_AUDIT.md` ;
- `docs/audit/DATABASE_STATUS.md`.

L’audit indiquait l’absence de Laravel et Composer, l’absence d’accès PostgreSQL authentifié et l’ouverture du port `localhost:5432` sans schéma vérifiable.

## Versions vérifiées

| Composant | Version | Résultat |
|---|---:|---|
| PHP | 8.4.19 | compatible avec Laravel 13 |
| Composer | 2.11.3 | installé localement dans `backend/.tools/composer.phar` |
| Laravel Framework | 13.45.0 | installé |
| Laravel application skeleton | 13.11.0 | installé |
| `pdo_pgsql` | activée | détectée |
| `pgsql` | activée | détectée |

Laravel 13 a été retenu car sa version stable officielle requiert PHP >= 8.3 ; l’environnement PHP 8.4.19 satisfait cette contrainte.

## Commandes réellement exécutées

Depuis PowerShell :

```powershell
php -v
php -m
php backend\.tools\composer.phar --version
php backend\.tools\composer.phar create-project laravel/laravel:^13.0 backend\laravel --no-interaction --prefer-dist
php artisan about
php artisan route:list --path=api
php artisan test
vendor\bin\pint
vendor\bin\pint --test
php artisan serve --host=127.0.0.1 --port=8123
```

Le serveur de développement a ensuite été arrêté proprement. Le hook post-install de `create-project` a exécuté automatiquement les migrations techniques par défaut sur le fichier SQLite local généré par Laravel (`database/database.sqlite`). Aucune migration n’a ciblé PostgreSQL ou la base métier ; aucune commande `migrate:fresh`, `db:wipe` ou import CSV n’a été exécutée.

## Fichiers et composants créés ou adaptés

### Configuration

- `config/database.php` : connexions `application` et `business` PostgreSQL.
- `config/3t.php` : paramètres API, IA, Power BI, CORS et limites SQL.
- `config/cors.php` : origines explicitement autorisées.
- `config/app.php` : timezone issue de `APP_TIMEZONE`.
- `.env.example` : variables demandées, sans secrets réels.
- `.gitignore` racine : exclusion de Composer local, vendor, `.env` et artefacts Laravel.

La connexion `business` cible `3t_manager_copilot` mais aucun identifiant n’est fourni. Elle devra utiliser un rôle PostgreSQL strictement en lecture seule. Les migrations Laravel ne sont pas destinées à cette connexion.

### API

- `routes/api.php` avec préfixe `/api/v1`.
- `HealthController` : état réel du processus et statut de configuration de la base métier.
- `CapabilitiesController` : capacités réellement activées et fonctionnalités encore indisponibles.
- `RequestId` : propagation ou génération de `X-Request-Id`.
- `ApiResponse` : enveloppe JSON `data`/`meta` homogène.
- bootstrap Laravel configuré pour les routes API et le middleware global.

### Tests

- `tests/Feature/Api/HealthTest.php`.
- `tests/Feature/Api/ConfigurationTest.php`.
- Répertoires d’architecture préparés avec `.gitkeep` sans classes vides inutiles.

### Exploitation

- `backend/laravel/Dockerfile` avec PHP 8.4 CLI et extension `pdo_pgsql`.
- `backend/laravel/README.md` avec commandes Windows.

## Résultats des tests

```text
php artisan test
8 tests passed, 25 assertions

vendor\\bin\\pint --test
passed
```

Vérification HTTP réelle :

- `GET /api/v1/health` → HTTP 200, réponse JSON valide, `status=ok`, `X-Request-Id` présent.
- `GET /api/v1/capabilities` → HTTP 200, `business_data_access=read_only`, IA et Power BI signalés désactivés.
- Route inconnue API → erreur JSON 404 testée.

## Limites et points explicitement non réalisés

- Aucun modèle Eloquent métier n’a été créé.
- Aucune table métier n’a été recréée ou modifiée.
- Aucun package Sanctum n’a été ajouté : l’authentification est optionnelle et désactivée à ce stade.
- Aucun service IA, appel Groq/Ollama, frontend, Power BI ou Docker Compose n’a été démarré.
- Les migrations techniques générées par le skeleton Laravel existent dans `database/migrations` et le hook d’installation les a appliquées uniquement au SQLite local généré ; aucune migration n’a été exécutée sur la base métier.
- La connexion réelle à PostgreSQL reste bloquée par l’absence d’identifiants et de client PostgreSQL, conformément à l’audit.

La phase s’arrête ici. La prochaine phase devra d’abord valider le schéma PostgreSQL réel et le rôle de lecture seule avant de créer les modèles métier.
