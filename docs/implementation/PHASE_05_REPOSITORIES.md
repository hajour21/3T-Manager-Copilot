# Phase 05 — Repositories et accès aux données

## Réalisé

- Ajout d'une interface minimale `ReadOnlyRepository` et d'un repository abstrait commun pour les opérations réellement partagées : lecture par identifiant, pagination et comptage.
- Ajout de `AgencyRepository`, `ClientRepository`, `SupplierRepository`, `HotelRepository` et `BookingRepository`.
- Renforcement de `ExchangeRateRepository` avec recherche par clé composite et conversion à date fixe entre deux devises.
- Enregistrement explicite des repositories dans le conteneur Laravel via `AppServiceProvider`.
- Les repositories n'exposent aucune écriture sur les tables métier.
- Les filtres Booking utilisent les bindings Eloquent et une liste contrôlée de références et de regroupements.
- Les fournisseurs homonymes restent distincts : la recherche normalisée retourne une requête triée par identifiant et ne fusionne aucune ligne.
- La colonne `destination` n'est pas présente dans le schéma vérifié disponible (`bookings_postgresql.csv`). Le repository la refuse explicitement tant que le schéma PostgreSQL réel ne confirme pas une colonne correspondante.

## Tests exécutés

```text
vendor/bin/pint --test
php artisan test
```

Résultats du 08/12/2026 : Pint réussi ; 24 tests réussis, 100 assertions.

Les tests de repository utilisent SQLite en mémoire pour vérifier les bindings, les filtres et la stratégie de clé composite sans écrire dans PostgreSQL.

## Limites et prochaine vérification

La connexion PostgreSQL métier n'étant pas disponible, les volumes, les plans `EXPLAIN`, les index réels et les agrégations sur les six tables n'ont pas été vérifiés dans cette phase. Aucune modification de schéma ni création d'index n'a été exécutée.
