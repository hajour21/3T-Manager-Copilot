# Schéma PostgreSQL — état de validation

## Statut

Le schéma PostgreSQL réel n’a pas pu être inspecté pendant la Mission 02. Le port `localhost:5432` répond, mais aucune connexion authentifiée à `3t_manager_copilot` n’est disponible dans l’environnement. Les informations ci-dessous distinguent donc le contrat attendu des éléments effectivement vérifiés dans les fichiers CSV.

## Tables attendues

| Table | Colonnes attendues |
|---|---|
| `agencies` | `id`, `nom`, `segment`, `ville` |
| `clients` | `id`, `type`, `pays` |
| `fournisseurs` | `id`, `nom`, `type`, `pays` |
| `hotels` | `id`, `nom`, `ville`, `etoiles` ou `étoiles`, `fournisseur_id` |
| `exchange_rates` | `date_taux`, `devise`, `taux_tnd` |
| `bookings` | `id`, `date_creation`, `date_service`, `produit`, `statut`, `canal`, `agence_id`, `client_id`, `fournisseur_id`, `prix_net`, `prix_vente`, `devise`, `hotel_id` |

Total attendu : 32 colonnes.

Les en-têtes des CSV locaux correspondent à ce contrat. Cela ne constitue pas une preuve du schéma PostgreSQL.

## Vérifications prévues

`business:schema` interroge sans écriture :

- `information_schema.tables` pour les tables publiques ;
- `information_schema.columns` pour types, nullabilité, précision et échelle NUMERIC ;
- `information_schema.table_constraints` et `key_column_usage` pour PK, FK, UNIQUE et CHECK ;
- `pg_catalog.pg_indexes` pour les index ;
- la présence exacte de la clé composite `exchange_rates(date_taux, devise)` ;
- la relation `hotels.fournisseur_id -> fournisseurs.id` ;
- la relation attendue entre `bookings` et `exchange_rates` sur `(date_creation, devise)` ;
- la détection du nom réel de la colonne des étoiles (`etoiles` ou `étoiles`).

## Connexion Laravel

La connexion nommée `business` est configurée dans `backend/laravel/config/database.php` avec les variables :

```text
BUSINESS_DB_HOST
BUSINESS_DB_PORT
BUSINESS_DB_DATABASE
BUSINESS_DB_USERNAME
BUSINESS_DB_PASSWORD
```

Elle pointe par défaut vers `3t_manager_copilot` et ne doit utiliser qu’un rôle PostgreSQL en lecture seule. Les modèles Eloquent de la Mission 03 suivent le contrat de colonnes documenté, mais leur correspondance avec le schéma PostgreSQL réel reste à confirmer dès que l’accès sera disponible. Aucune migration métier n’a été ajoutée.
