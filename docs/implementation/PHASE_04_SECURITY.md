# Phase 04 — Sécurité SQL et protection des données

## Réalisé

- Ajout de `database/roles.sql` pour préparer les rôles `copilot_readonly`, `powerbi_reader` et `copilot_app` sans secrets.
- Ajout des limites SQL configurables dans `config/3t.php` et `.env.example`.
- Ajout de `BusinessReadOnlyTransaction`, `BusinessQueryLimits` et `QueryAllowList`.
- Ajout de tests unitaires contre les injections d'identifiants SQL, les tailles excessives et l'exposition de mots de passe dans le script.

## Commandes exécutées

```text
php artisan test
vendor/bin/pint --test
```

Résultats obtenus le 08/12/2026 : `vendor/bin/pint --test` réussi ; `php artisan test` réussi avec 22 tests, 96 assertions.

## Limites de validation

Le script PostgreSQL n'a pas été appliqué. La connexion à la base métier et la validation effective des privilèges PostgreSQL n'étaient pas disponibles lors de cette phase. Aucun test destructeur n'a été exécuté sur la base métier.
