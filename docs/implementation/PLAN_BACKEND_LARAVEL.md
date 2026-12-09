# Plan progressif — Backend Laravel

Ce plan couvre uniquement le backend Laravel et ses contrats avec le futur service IA. Le frontend et l’implémentation FastAPI sont explicitement hors périmètre de la première phase.

## Phase 0 — Inventaire et contrat de non-régression

1. Obtenir un accès de lecture contrôlé à PostgreSQL 17 ou un dump de schéma sans secrets.
2. Exporter la liste des six tables métier, colonnes, types, clés, contraintes, index et permissions.
3. Vérifier la base cible `3t_manager_copilot` et confirmer les données à préserver.
4. Inventorier les templates Google Stitch et les artefacts Power BI.
5. Écrire les règles d’accès en lecture seule et les tests de non-écriture.

Livrable : inventaire signé du schéma et matrice des permissions.

## Phase 1 — Socle Laravel

1. Initialiser Laravel avec PHP version validée.
2. Configurer `.env.example`, PostgreSQL et Docker Compose sans secret.
3. Ajouter Laravel Sanctum et la séparation des guards nécessaires.
4. Ajouter les tests Pest ou PHPUnit et les contrôles CI.
5. Définir versionnement, format d’erreur API, logs et corrélation des requêtes.

Livrable : application Laravel démarrable, authentification de base testée, sans migration des tables métier.

## Phase 2 — Connexion héritée en lecture seule

1. Déclarer les modèles Eloquent correspondant aux six tables existantes sans migrations de création.
2. Forcer une connexion ou un rôle PostgreSQL sans privilèges d’écriture pour les requêtes métier.
3. Exposer des query services/repositories spécialisés et bornés.
4. Ajouter des tests qui vérifient l’absence d’opérations d’écriture.

Livrable : lecture métier contrôlée et testée, sans modification de données.

## Phase 3 — Tables applicatives séparées

1. Créer les migrations Laravel uniquement pour `users`, `conversations` et `messages`.
2. Définir les relations, index, suppressions et règles de rétention.
3. Couvrir les autorisations utilisateur et l’isolation des conversations.

Livrable : stockage applicatif séparé, traçable et migrable indépendamment de l’héritage métier.

## Phase 4 — API métier et calculs

1. Construire les endpoints REST versionnés.
2. Implémenter les services métier et calculs financiers uniquement en PHP.
3. Ajouter validation, pagination, limites de volume, autorisations et tests d’intégration.
4. Produire des DTO/resources stables pour le frontend et le service IA.

Livrable : contrat REST métier documenté par OpenAPI et couvert par tests.

## Phase 5 — Contrat interne IA

1. Définir les endpoints Laravel strictement nécessaires aux tools IA.
2. Authentifier FastAPI par un mécanisme interne rotatif et limité.
3. Ajouter scopes, allowlist d’outils, timeouts, idempotence et audit logs.
4. Documenter les réponses structurées et les erreurs consommables par FastAPI.

Livrable : contrat interne sécurisé, sans accès direct de FastAPI aux tables métier.

## Phase 6 — Vues analytiques Power BI

1. Définir les indicateurs validés par le métier.
2. Concevoir des vues PostgreSQL en lecture seule, sans exposer de secrets ni données inutiles.
3. Tester les agrégations contre les calculs Laravel de référence.
4. Connecter Power BI à ces vues après validation des permissions.

Livrable : modèle analytique stable et documenté.

## Phase 7 — Déploiement et exploitation

1. Compléter Docker Compose : Laravel, worker éventuel, FastAPI, PostgreSQL externe ou service dédié.
2. Ajouter health checks, métriques, logs structurés, sauvegardes et procédure de restauration.
3. Exécuter tests, scans de secrets, tests de permissions et tests de non-régression.
4. Déployer progressivement avec rollback documenté.

Livrable : environnement reproductible et procédure d’exploitation.

## Première action requise

Avant toute génération de modèle ou migration Laravel, fournir soit un accès de lecture contrôlé, soit un export de schéma PostgreSQL anonymisé. Sans cela, créer les six tables métier dans des migrations serait contraire aux invariants de cette architecture.

