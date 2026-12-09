# Intégration PostgreSQL

La base métier attendue est `3t_manager_copilot` sur le port 5432. Laravel utilise la connexion `business` pour `agencies`, `clients`, `fournisseurs`, `hotels`, `exchange_rates` et `bookings`.

Les migrations Laravel ciblent uniquement `application`. Aucune migration métier, import CSV, suppression ou réimportation n’a été exécuté durant cette mission.

La validation réelle est bloquée dans l’environnement courant par l’absence du rôle PostgreSQL `CodexSandboxOffline`. Les volumes 3/250/10/30/1095/1000 et le total 2388 ne sont donc pas déclarés vérifiés.
