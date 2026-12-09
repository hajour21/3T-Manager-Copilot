# Authentification et RBAC

## Architecture

L'authentification SPA utilise Laravel Sanctum en mode stateful : session serveur, cookie HttpOnly, CSRF et middleware `auth:sanctum`. Aucun JWT n'est utilisé et aucun secret d'authentification n'est stocké dans `localStorage`.

Les migrations utilisateurs, `user_agencies` et personal access tokens ciblent explicitement la connexion `application`. Elles ne ciblent jamais `business`. La session utilise le driver fichier par défaut ; aucune table `sessions` n'est nécessaire dans cette configuration.

## Comptes et rôles

Les rôles sont `ADMIN` et `MANAGER`. Il n'existe aucun compte ou mot de passe par défaut. La commande `php artisan auth:create-user email@example.com --role=ADMIN` demande le mot de passe de façon masquée et exige au moins 12 caractères.

Le hash du mot de passe est masqué par le modèle et n'est jamais retourné par l'API. Les privilèges d'agence sont vérifiés côté serveur dans `User::hasAgencyAccess` et la Gate `manage-agency`.

## État

`AUTH_ENABLED=false` reste la valeur de démonstration par défaut. En production, activer explicitement l'authentification, configurer HTTPS, `SESSION_SECURE_COOKIE=true`, les domaines Sanctum et les origines CORS exactes.

Les accès Microsoft Entra ID et Power BI ne sont pas simulés. Une stratégie RLS Power BI devra reprendre le même périmètre d'agence avant activation multi-manager.
