# État de la base PostgreSQL — Audit initial

## Identité attendue

- Base annoncée : `3t_manager_copilot`.
- Serveur annoncé : `localhost`.
- Port annoncé : `5432`.
- Version attendue : PostgreSQL 17.

## Vérifications réellement effectuées

- Le port TCP `localhost:5432` répond.
- `psql` et `pg_isready` ne sont pas installés ou accessibles dans l’environnement.
- Une tentative de connexion en lecture seule sans mot de passe ni secret fourni a échoué avant l’inspection du schéma, car le rôle PostgreSQL par défaut de l’environnement n’existe pas.
- Aucun nom de table, aucune contrainte, aucun type de colonne et aucun nombre de lignes de la base réelle n’a donc été vérifié.
- Aucune requête d’écriture n’a été exécutée.

## Volumes vérifiés dans les fichiers locaux

Les comptes ci-dessous sont calculés sur les CSV, en excluant la ligne d’en-tête :

| Fichier | Lignes de données | Attendu | Statut |
|---|---:|---:|---|
| `agencies.csv` | 3 | 3 | concordant |
| `clients.csv` | 250 | 250 | concordant |
| `fournisseurs.csv` | 10 | 10 | concordant |
| `hotels.csv` | 30 | 30 | concordant |
| `exchange_rates.csv` | 1 095 | 1 095 | concordant |
| `bookings.csv` | 1 000 | 1 000 | concordant |
| `bookings_postgresql.csv` | 1 000 | 1 000 | concordant avec l’attendu, base non vérifiée |

Total local attendu : 2 388 enregistrements.

`metadata.json` confirme les volumes, le caractère synthétique, la graine `42`, la période du 1er décembre 2025 au 30 novembre 2026 et la devise de référence TND. Son hash SHA-256 est présent dans le fichier, mais aucune comparaison avec une base n’a été possible.

## Schéma annoncé, non confirmé

Les colonnes annoncées dans la mission sont présentes dans les en-têtes des CSV locaux :

- `agencies` : `id, nom, segment, ville` ;
- `clients` : `id, type, pays` ;
- `fournisseurs` : `id, nom, type, pays` ;
- `hotels` : `id, nom, ville, étoiles, fournisseur_id` ;
- `exchange_rates` : `date_taux, devise, taux_tnd` ;
- `bookings` : `id, date_creation, date_service, produit, statut, canal, agence_id, client_id, fournisseur_id, prix_net, prix_vente, devise, hotel_id`.

Cela confirme les fichiers, pas le schéma PostgreSQL réel ni les clés étrangères.

## Conditions de validation ultérieure

Fournir un accès nominatif à privilèges minimaux ou un dump de schéma anonymisé. Les premières requêtes devront être limitées à `current_database()`, la version serveur, `information_schema`, `pg_catalog` et des `COUNT(*)` ciblés. Aucun import et aucune migration ne doit précéder cette validation.

