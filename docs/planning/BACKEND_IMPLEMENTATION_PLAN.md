# Plan d’implémentation backend

Ce plan est proposé à partir de l’audit initial. Il ne lance aucune installation et ne vaut pas validation du schéma PostgreSQL.

## Phase 0 — Accès et contrat de données

- Obtenir un compte PostgreSQL de lecture contrôlé ou un export anonymisé du schéma.
- Confirmer PostgreSQL 17, la base `3t_manager_copilot`, les six tables, leurs types, contraintes, index et relations.
- Comparer les volumes réels aux CSV sans importer ni réécrire les données.
- Décider quel fichier est la référence entre `bookings.csv`, `bookings2.csv` et `bookings_postgresql.csv`.
- Confirmer l’encodage et la convention décimale des données.

**Sortie :** inventaire signé du schéma, matrice des permissions et règles de non-écriture.

## Phase 1 — Socle Laravel

- Installer Composer dans l’environnement de développement.
- Choisir une version Laravel compatible avec PHP 8.4 et la politique de support du projet.
- Initialiser Laravel et ses tests Pest ou PHPUnit.
- Configurer PostgreSQL sans commit de secrets.
- Configurer les réponses d’erreur, logs, health checks et versionnement API.

**Garde-fou :** aucune migration des six tables existantes.

## Phase 2 — Accès métier en lecture seule

- Créer les modèles Eloquent ou query services correspondant au schéma vérifié.
- Utiliser un rôle PostgreSQL dépourvu de privilèges `INSERT`, `UPDATE`, `DELETE`, `CREATE` et `ALTER` sur les tables métier.
- Ajouter tests de lecture, tests de bornage et tests confirmant l’absence d’écriture.
- Formaliser les conventions de dates, statuts, devises et conversions.

## Phase 3 — Données applicatives séparées

- Ajouter uniquement les migrations Laravel pour utilisateurs, conversations et messages.
- Définir les relations et l’isolation par utilisateur/organisation.
- Ajouter Sanctum seulement selon le besoin confirmé, avec expiration, révocation et scopes.
- Tester l’autorisation sur chaque conversation et message.

## Phase 4 — Services métier et API REST

- Implémenter les services de CA, marge, réservations, annulations, agences, fournisseurs, hôtels et conversions.
- Centraliser les calculs en PHP/SQL déterministe ; exclure les calculs du LLM.
- Exposer des resources/DTO versionnés avec période, devise, filtres et provenance.
- Couvrir les User Stories Must Have du backlog par tests unitaires et d’intégration.

## Phase 5 — Contrat interne FastAPI

- Définir une allowlist de tools Laravel utilisables par l’agent.
- Authentifier les appels internes avec un mécanisme rotatif et à privilèges minimaux.
- Ajouter timeouts, idempotence, limites de lignes, audit logs et corrélation.
- Faire retourner à FastAPI des résultats calculés par Laravel, jamais des données brutes non bornées.

## Phase 6 — Vues Power BI

- Valider les indicateurs avec les résultats Laravel de référence.
- Créer des vues analytiques PostgreSQL dédiées, documentées et en lecture seule.
- Tester les agrégations, filtres temporels et conversions de devise.
- Connecter Power BI uniquement après validation des permissions et de la volumétrie.

## Phase 7 — Docker Compose et exploitation

- Définir les services Laravel, worker éventuel, FastAPI et dépendances nécessaires.
- Ne pas embarquer une base qui écraserait ou recréerait la base existante sans décision explicite.
- Ajouter health checks, sauvegardes, restauration testée, logs et rollback.
- Exécuter CI : tests Laravel, tests IA, analyse statique, scan de secrets et tests de permissions.

## Priorité immédiate

Le prochain travail autorisé est la collecte du schéma PostgreSQL en lecture seule. Tant que ce blocage n’est pas levé, il ne faut ni générer les modèles Eloquent métier, ni écrire des migrations de tables existantes, ni importer les CSV.

