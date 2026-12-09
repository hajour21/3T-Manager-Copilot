# Stratégie de tests

La suite Laravel reste PHPUnit (configuration existante). Les tests unitaires et Feature utilisent SQLite en mémoire uniquement pour les comportements techniques qui ne nécessitent pas PostgreSQL. Cette configuration ne constitue pas une preuve de compatibilité PostgreSQL.

Les tests métier réels nécessitant une base sont classés Integration et doivent utiliser une base PostgreSQL isolée, avec un compte dédié et une variable `TEST_BUSINESS_DATABASE`. Ils ne doivent jamais appeler `RefreshDatabase`, `migrate:fresh`, `db:wipe` ou une migration sur la connexion `business` de production.

Les tests couvrent configuration, API, authentification, autorisation, modèles, repositories, services, finance, conversion, conversations, visualisation, gateway HTTP, sécurité SQL et erreurs. Les contrôles exigeant PostgreSQL restent non exécutés tant qu'une base isolée n'est pas configurée.
