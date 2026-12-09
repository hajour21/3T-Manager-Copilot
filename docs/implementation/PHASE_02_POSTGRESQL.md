# Phase 02 — Connexion Laravel et validation PostgreSQL

## Périmètre réalisé

- Connexion Laravel nommée `business` configurée avec `BUSINESS_DB_*`.
- Vérification de la présence de `pdo_pgsql` et `pgsql` dans PHP.
- Commandes Artisan en lecture seule : `business:check`, `business:schema`, `business:validate`.
- Script SQL de contrôles : `database/validate_data.sql`.
- Endpoint `GET /api/v1/health/database` avec détail limité aux environnements local/testing.
- Tests de non-exposition des credentials et de disponibilité de l’endpoint.

## Fichiers créés

- `backend/laravel/app/Services/Business/BusinessDatabaseInspector.php`.
- `backend/laravel/app/Services/Business/BusinessDataValidator.php`.
- `backend/laravel/app/Console/Commands/BusinessCheck.php`.
- `backend/laravel/app/Console/Commands/BusinessSchema.php`.
- `backend/laravel/app/Console/Commands/BusinessValidate.php`.
- `backend/laravel/app/Http/Controllers/Api/V1/DatabaseHealthController.php`.
- `backend/laravel/tests/Feature/Api/DatabaseHealthTest.php`.
- `database/validate_data.sql`.
- `docs/database/DATABASE_SCHEMA.md`.
- `docs/database/DATABASE_VALIDATION_REPORT.md`.

## Commandes exécutées

```powershell
php -m
Test-NetConnection localhost -Port 5432
php artisan list business
php artisan route:list --path=api
php artisan test
vendor\bin\pint
php artisan business:check
php artisan business:schema
php artisan business:validate
```

Résultats :

- extensions `pdo_pgsql` et `pgsql` : présentes lors de l’audit de l’environnement ;
- routes API : `health`, `health/database`, `capabilities` détectées ;
- tests Laravel : 9 tests passés, 28 assertions ;
- Pint : validé après formatage ;
- les trois commandes business : code `1` attendu, connexion PostgreSQL indisponible.

## Procédure administrative nécessaire, non exécutée

Un administrateur PostgreSQL devra créer ou confirmer un rôle de lecture sans mettre le rôle administrateur dans Laravel. Exemple à adapter par l’administrateur, sans mot de passe dans Git :

```sql
CREATE ROLE manager_copilot_readonly LOGIN;
GRANT CONNECT ON DATABASE 3t_manager_copilot TO manager_copilot_readonly;
GRANT USAGE ON SCHEMA public TO manager_copilot_readonly;
GRANT SELECT ON TABLE agencies, clients, fournisseurs, hotels, exchange_rates, bookings
TO manager_copilot_readonly;
ALTER ROLE manager_copilot_readonly SET default_transaction_read_only = on;
```

Le secret doit être transmis hors dépôt et injecté dans `BUSINESS_DB_PASSWORD`. Cette procédure n’a pas été exécutée.

## Garanties de non-modification

Aucune migration, import CSV, requête DDL, `INSERT`, `UPDATE`, `DELETE`, `TRUNCATE`, `DROP TABLE`, `migrate:fresh`, `migrate:refresh` ou `db:wipe` n’a été exécuté. Le script SQL ne contient que des `SELECT`.

La phase s’arrête avec un blocage d’accès, sans correction automatique des données.

