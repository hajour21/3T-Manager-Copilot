# Architecture cible — 3T Manager Copilot

## Décision officielle

L’architecture cible est hybride, avec une séparation nette entre le backend métier et le service IA :

```text
React + TypeScript + Vite + Tailwind + Recharts
                         |
                   API REST Laravel
          Auth Sanctum | Eloquent | services métier
                         |
              PostgreSQL 17 (source existante)
                 |                         |
      vues analytiques en lecture       Power BI
                         |
       FastAPI interne d’orchestration IA uniquement
             Groq API / Ollama / prompts / tools
```

Laravel centralise les API REST, les utilisateurs, les autorisations, les conversations, les messages, les calculs financiers et l’accès sécurisé aux données. FastAPI ne possède pas de logique métier concurrente : il orchestre l’agent, interprète les demandes, gère les ambiguïtés et appelle des endpoints internes Laravel autorisés.

## Composants

### Backend Laravel

- PHP Laravel et Eloquent.
- API REST versionnée.
- Laravel Sanctum pour l’authentification des utilisateurs et des appels internes.
- Services métier dédiés pour les calculs et règles de gestion.
- Repositories ou query services en lecture seule pour les six tables métier existantes.
- Migrations séparées pour les tables applicatives : utilisateurs, conversations et messages.
- Aucun `CREATE`, `ALTER`, `DROP` ou migration de reconstruction des tables métier existantes.

### Microservice FastAPI

- Python/FastAPI conservé dans `backend/` comme frontière du service IA.
- Prompt engineering, tool calling, gestion des ambiguïtés et adaptateurs Groq/Ollama.
- Aucun calcul financier ou accès direct non contrôlé aux tables métier.
- Appels uniquement vers des API internes Laravel authentifiées et autorisées.

### Données et BI

- PostgreSQL 17 existant : source de vérité à préserver intégralement.
- Les six tables métier, leurs contraintes, identifiants et données seront introspectés avant tout changement.
- Des vues analytiques PostgreSQL dédiées pourront être ajoutées uniquement après validation du schéma et de la stratégie de déploiement.
- Power BI consommera ces vues partagées en lecture seule.

### Frontend et templates

- React, TypeScript, Vite, Tailwind CSS et Recharts sont la cible du frontend.
- Les templates Google Stitch existants doivent être conservés et inventoriés avant toute intégration frontend.

## Invariants de sécurité et d’intégrité

1. Aucun secret, mot de passe, clé Groq ou jeton Sanctum n’est versionné.
2. Les données métier sont accessibles en lecture seule depuis Laravel et Power BI.
3. FastAPI ne duplique pas les règles métier.
4. Les migrations Laravel applicatives sont indépendantes des tables métier héritées.
5. Toute modification du schéma PostgreSQL est précédée d’un inventaire, d’une sauvegarde validée et d’une approbation explicite.
6. Les endpoints internes Laravel destinés à FastAPI appliquent authentification, autorisation, validation d’entrée, limites de volume et journalisation.

## Éléments vérifiés dans le workspace

- Répo Git sur `main`, commit initial `c3e4364`.
- Présence de `backend/` avec un squelette FastAPI, ses dépendances et ses tests.
- Présence de `.env.example`, `.gitignore`, `database/`, `frontend/`, `powerbi/`, `evaluation/` et `docs/`.
- Absence de `composer.json`, `artisan`, migrations Laravel, `package.json`, `docker-compose.yml`, schéma SQL et configuration PostgreSQL.
- Aucun fichier contenant un template Google Stitch n’a été trouvé.
- Aucun rapport d’audit initial n’a été trouvé dans la répo ou dans le dossier de projet.

## Hypothèses non vérifiées

- La base `3t_manager_copilot` existe bien dans un environnement PostgreSQL 17 accessible à l’équipe.
- Les six tables métier correspondent au périmètre fonctionnel annoncé, mais leurs noms, colonnes et contraintes ne sont pas connus ici.
- Les templates Stitch existent hors de cette répo ou seront fournis ultérieurement.
- Les contrats d’API internes Laravel ↔ FastAPI restent à définir.

## Blocages actuels

- Aucun accès PostgreSQL, dump, DSN non secret ou export de schéma n’est disponible pour confirmer les six tables et leurs contraintes.
- Aucun projet Laravel existant n’est disponible comme point de départ.
- Aucun fichier Stitch n’est disponible pour audit.
- Les versions PHP, Laravel, Node.js et PostgreSQL de l’environnement cible ne sont pas confirmées.

