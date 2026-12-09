# Phase 10 — Authentification simple ADMIN / MANAGER

## Périmètre réalisé

- Authentification Laravel Sanctum stateful par session et cookies.
- Rôles stricts `ADMIN` et `MANAGER` via enum, middleware et Gate.
- Profil et changement de mot de passe avec validation serveur.
- Activation/désactivation des comptes ; auto-désactivation interdite.
- Administration des utilisateurs réservée à `ADMIN`.
- Association d’un manager à une agence validée par lecture sur la base métier.
- Interface React `/admin/users` réservée aux administrateurs.
- Aucun endpoint d’inscription publique et aucun mot de passe par défaut.

## Fichiers principaux

- `backend/laravel/app/Enums/UserRole.php`
- `backend/laravel/app/Http/Middleware/EnsureActiveUser.php`
- `backend/laravel/app/Http/Controllers/Api/V1/AuthController.php`
- `backend/laravel/app/Http/Controllers/Api/V1/AdminUserController.php`
- `backend/laravel/database/migrations/2026_12_09_120000_add_user_scope_fields.php`
- `frontend/src/pages/AdminUsersPage.tsx`

## Vérifications

- Lint PHP des fichiers modifiés : réussi.
- `php artisan route:list --path=api/v1/auth` : routes login, logout, me, profil et mot de passe présentes.
- `php artisan route:list --path=api/v1/admin` : routes d’administration présentes.
- `php artisan migrate:status` : bloqué ; le rôle PostgreSQL `CodexSandboxOffline` n’existe pas dans l’environnement courant.
- Aucun `migrate`, aucune écriture et aucune modification de table métier n’a été exécutée.
- Frontend : typecheck, lint, tests Vitest et build réussis avant l’ajout de la page admin ; ils doivent être relancés après cette modification.

## Sécurité et limites

Les migrations techniques ciblent uniquement la connexion `application`. La base `business` reste en lecture seule. Une clé étrangère directe vers `business.agencies` est impossible entre deux bases PostgreSQL distinctes ; l’identifiant d’agence est donc vérifié par Laravel via la connexion métier.

Avant utilisation réelle, configurer `AUTH_ENABLED=true`, une base applicative accessible, HTTPS en production, les domaines Sanctum et les origines CORS exactes. Les comptes doivent être créés avec `php artisan auth:create-user` et un mot de passe saisi masqué.
