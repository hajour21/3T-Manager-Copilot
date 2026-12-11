# Audit de l'existant

## Périmètre audité

Le dépôt contient :

- `frontend/` : application React/Vite, routes protégées, interface de conversation, dashboard et graphiques Recharts.
- `backend/laravel/` : API Laravel/Sanctum, conversations, authentification, services analytiques et registre d'outils.
- `ai-service/` : microservice FastAPI, orchestration, Ollama, prompts, schémas, validations, mémoire et sanitisation PII.
- `docker-compose.yml` : backend, frontend, deux PostgreSQL et service IA ; Ollama externe par défaut via `host.docker.internal`.
- `database/` et `docker/postgres/business-init/` : schéma, rôles, vues et validation de la base métier.
- `evaluation/` et `scripts/e2e_smoke.py` : jeu de 50 questions, ground truth, évaluateur et smoke test.

## Cartographie des responsabilités

| Module | Responsabilité | Preuve |
|---|---|---|
| React | Navigation, authentification client, conversations, tableaux et graphiques | `frontend/src/routes`, `frontend/src/pages`, `frontend/src/api` |
| Laravel | Contrat REST, session Sanctum, persistance, sécurité et calculs métier | `backend/laravel/routes`, `app/Http`, `app/Services` |
| FastAPI | Classification, paramètres, orchestration et réponse IA | `ai-service/app/routes.py`, `app/orchestration.py` |
| Ollama | Inférence locale configurable | `ai-service/app/providers/ollama_provider.py`, Compose |
| PostgreSQL application | Utilisateurs, conversations et messages | migrations Laravel, `application-db` |
| PostgreSQL métier | agences, clients, fournisseurs, hôtels, réservations et taux | `001_schema.sql` |

## Constats importants

1. Le chemin d'exécution conversationnel utilisé par l'API passe par Laravel puis FastAPI ; les modules Python sous `backend/app` sont un squelette séparé et ne sont pas le chemin principal du Compose actuel.
2. Les calculs de chiffre d'affaires, marge, prix et conversion sont réalisés par Laravel et PostgreSQL, pas par le LLM.
3. Le parseur déterministe de `ai-service/app/orchestration.py` prend en charge un sous-ensemble connu avant l'appel LLM. Le LLM intervient pour les intentions non résolues et les outils structurés.
4. Les résultats de l'évaluation ne doivent pas être déduits de la présence du jeu de questions ; ils nécessitent l'exécution du benchmark et un fichier de prédictions.
5. Power BI est optionnel et non configuré dans le smoke test courant (`powerbi: not_configured`).

## Anomalies ou limites observées

- Encodage mojibaké visible dans certains fichiers et messages affichés ; impact lisibilité, sans changer les noms SQL exécutés.
- Le catalogue d'outils est déclaré à la fois dans FastAPI et Laravel ; cette duplication impose une vérification de cohérence.
- Le frontend peut afficher des réponses historiques après un redémarrage ; une nouvelle conversation ou un rechargement forcé est nécessaire pour tester un correctif.
- `evaluation/evaluate.py` mesure le statut et les filtres fournis dans un fichier de prédictions, mais indique que l'exactitude numérique est non implémentée sans schéma de résultats.
