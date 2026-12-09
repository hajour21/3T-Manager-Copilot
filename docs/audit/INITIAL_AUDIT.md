# Audit initial — 3T Manager Copilot

Date de l’audit : 8 décembre 2026  
Périmètre : `C:\Users\user\Desktop\3t` et la répo `3T-Manager-Copilot`  
Mode : inspection en lecture seule

## Résumé exécutif

Le dépôt GitHub a été cloné avec succès, mais il est encore au stade initial : le commit distant `c3e4364` ne contient que le README d’origine. Les autres fichiers actuellement visibles sont des changements locaux non commités issus de l’initialisation précédente du projet.

Le workspace parent contient un dataset synthétique cohérent avec les volumes annoncés et un Product Backlog exploitable. Aucun projet Laravel, frontend React, configuration Docker Compose, script SQL de création/validation, notebook Colab, document UML ou template Google Stitch n’a été trouvé.

Un service écoute sur `localhost:5432`, mais la connexion sans identifiants fournis à `3t_manager_copilot` échoue car le rôle PostgreSQL par défaut utilisé par l’environnement n’existe pas. Le schéma réel, les contraintes et les données de la base ne sont donc pas vérifiés.

## Éléments vérifiés

### Dépôt Git

- Remote : `https://github.com/hajour21/3T-Manager-Copilot.git`.
- Branche : `main`, alignée sur `origin/main` au début de l’audit.
- Dernier commit distant/local : `c3e4364 Initial commit`.
- État local : changements non commités (`README.md`) et nombreux fichiers non suivis issus de l’initialisation précédente.
- Aucun secret n’a été affiché ou recherché dans le contenu des fichiers.

### Fichiers présents dans la répo

- `README.md`, `.env.example`, `.gitignore`.
- `backend/` : squelette FastAPI, configuration, routes de santé, tests et dépendances Python.
- `database/`, `frontend/`, `powerbi/`, `evaluation/` : répertoires présents mais sans implémentation métier.
- `docs/` : documentation d’architecture et d’implémentation existante, plus les présents livrables d’audit.

Absents de la répo : `composer.json`, `artisan`, `package.json`, `docker-compose.yml`, migrations Laravel, modèles Eloquent, code React, scripts SQL, rapports UML et fichiers Stitch.

### Fichiers du workspace parent

- `3T_Product_Backlog.xlsx`.
- `3T_Manager_Copilot_Dataset.xlsx`.
- `3T_Dataset/` avec CSV, métadonnées, archives ZIP et un diagramme PNG Mermaid.
- Aucun fichier `.ipynb` ou script Google Colab trouvé.

### Product Backlog

Le fichier `C:\Users\user\Desktop\3t\3T_Product_Backlog.xlsx` a été lu en mode lecture seule :

- feuille `User Stories` : 43 User Stories non vides, plus la ligne d’en-tête ;
- feuille `Synthèse` : 12 Epics, 37 Must Have, 2 Should Have, 4 Could Have, 0 terminée, avancement 0 ;
- domaines visibles : conversation, CA, réservations, fournisseurs, hôtels/agences, devises, visualisation/traçabilité, IA, sécurité et génération des données.

### Outils détectés

| Composant | Résultat observé | Commentaire |
|---|---:|---|
| PHP | 8.4.19 | Présent ; version Laravel non choisie/validée par Composer |
| Composer | absent | Impossible d’initialiser ou vérifier Laravel |
| Extensions PHP | `pdo_pgsql`, `pgsql` | Présentes |
| PostgreSQL client | `psql` absent | Pas de client CLI disponible |
| `pg_isready` | absent | Vérification réalisée par test TCP uniquement |
| Python | 3.11.9 | Présent |
| Node.js | 24.13.1 | Présent |
| npm | 11.8.0 | Présent |
| Docker | 29.10.1 | Présent, avertissement d’accès à la configuration utilisateur |
| Docker Compose | v5.8.1 | Présent |
| Git | 2.53.0.windows.1 | Présent |

## Anomalies et risques

1. Le dépôt Git ne contient pas encore les composants de l’architecture officielle.
2. Les données locales sont externes à la répo et comprennent plusieurs variantes (`bookings.csv`, `bookings2.csv`, `bookings_postgresql.csv`) ; leur statut de référence doit être décidé par le métier.
3. Les fichiers CSV affichent des problèmes d’encodage dans la console Windows (`confirmée`, `étoiles` apparaissent parfois mojibakés) ; l’encodage réel doit être confirmé avant import ou comparaison.
4. `exchange_rates_postgresql.csv` n’a pas été trouvé sous ce nom ; seuls `exchange_rates.csv` et `3T_Manager_Copilot_Dataset - exchange_rates.csv` sont présents.
5. Le dataset contient des données synthétiques, selon `metadata.json`; il ne doit pas être confondu avec la base PostgreSQL de production ou de référence.
6. PHP est présent mais Composer ne l’est pas ; aucune compatibilité effective Laravel/PHP n’a donc été testée.
7. Node.js 24 est détecté, mais aucune version Vite/React/Tailwind n’est déclarée dans un `package.json`.
8. Docker est utilisable en version, mais signale un accès refusé à `C:\Users\user\.docker\config.json`; aucun test de stack n’a été lancé.

## Blocages

- Accès PostgreSQL authentifié ou export de schéma manquant.
- Absence de Composer et de projet Laravel.
- Absence de contrat API validé entre Laravel et FastAPI.
- Absence de templates Stitch et de configuration Power BI.
- Absence de scripts de création/validation PostgreSQL dans le workspace.

## Actions interdites et non exécutées

Aucune migration, import CSV, recréation de table, modification d’identifiant, désactivation de contrainte, `migrate:fresh`, `db:wipe`, modification de template Stitch ou démarrage frontend/IA n’a été effectué.

