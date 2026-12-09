# Phase 16 - Dockerisation et reproductibilité Laravel

## Réalisé

- Dockerfile Laravel PHP 8.4 avec `pdo_pgsql`, `pgsql`, BCMath et mbstring.
- Installation Composer sans secrets et exécution sous un utilisateur non-root.
- Entrypoint exécutant seulement les migrations techniques sur la connexion `application`.
- Compose avec backend, PostgreSQL applicatif et PostgreSQL métier autonome.
- Profils optionnels FastAPI et Ollama ; aucun faux service Power BI.
- Initialisation PostgreSQL isolée, import CSV en UTF-8 et vues analytiques minimales.
- Montage du dataset en lecture seule ; aucune action sur la base PostgreSQL Windows.
- Documentation Windows, Docker, tests et variables d'environnement.

## Vérification

Le contrôle `docker compose config --quiet` a réussi avec des variables de test. `php artisan test --stop-on-failure` a réussi avec 62 tests et 275 assertions ; Pint a également réussi.

Le build, le démarrage des conteneurs, les health checks et l'import PostgreSQL n'ont pas été exécutés : le daemon Docker Windows n'était pas accessible (`docker_engine` absent). Aucun lancement complet en une commande n'est donc déclaré fonctionnel.

Les CSV `bookings_postgresql.csv` et `exchange_rates_postgresql.csv` ne sont pas présents dans le dépôt/workspace inspecté ; le mode autonome utilise donc les CSV disponibles documentés dans `DATASET_DIR` et signale toute absence de fichier au démarrage.
