# Phase 03 — Modèles Eloquent et relations métier

## Résultat

Les six modèles métier sont créés dans `backend/laravel/app/Models/` et héritent d’un modèle `BusinessModel` configuré sur la connexion `business`, sans timestamps. Aucun modèle ne crée de migration et aucun modèle ne doit être utilisé pour écrire dans PostgreSQL.

Le schéma PostgreSQL réel reste inaccessible depuis la phase 02. Les modèles suivent donc le contrat attendu issu des CSV et de la documentation, sans prétendre confirmer les types, contraintes ou le nom réel de la colonne des étoiles en base.

## Modèles et tables

| Modèle | Table | Particularité |
|---|---|---|
| `Agency` | `agencies` | `hasMany Booking` |
| `Client` | `clients` | `hasMany Booking` |
| `Supplier` | `fournisseurs` | `hasMany Booking`, `hasMany Hotel` |
| `Hotel` | `hotels` | `belongsTo Supplier`, `hasMany Booking` |
| `Booking` | `bookings` | `belongsTo Agency`, `Client`, `Supplier`, `Hotel` optionnel |
| `ExchangeRate` | `exchange_rates` | pas de clé `id`, pas de timestamps |

Tous utilisent `connection = business` et `timestamps = false`.

## Types et sécurité financière

- Identifiants et clés étrangères : casts entiers.
- `hotel_id` : nullable côté schéma attendu, relation `belongsTo` optionnelle.
- Dates : casts `immutable_date:Y-m-d`.
- `prix_net` et `prix_vente` : casts `decimal:2`, conservés comme chaînes décimales par Eloquent.
- `taux_tnd` : cast `decimal:4`, sans conversion applicative en float.
- Aucun `created_at` ou `updated_at` n’est attendu.

## Taux de change composite

Eloquent ne reçoit pas de fausse clé primaire `id` pour `exchange_rates`. Le modèle déclare `primaryKey = null` et `incrementing = false`.

La recherche est réalisée par `ExchangeRateRepository::findByDateAndCurrency()` avec les deux prédicats :

```text
date_taux = date
AND devise = currency
```

`Booking::exchangeRate()` applique également simultanément `date_creation` et `devise`. Il ne s’agit volontairement pas d’un `belongsTo` Eloquent basé sur une seule colonne.

## Enums créés

- `ProductType` : `hotel`, `transfert`, `vol`.
- `BookingStatus` : `confirmée`, `annulée`.
- `BookingChannel` : `B2B`, `B2C`.
- `Currency` : `EUR`, `USD`, `TND`.
- `DateReference` : `date_creation`, `date_service`.

Les valeurs supplémentaires ne sont pas inventées : elles devront être confirmées sur les valeurs distinctes PostgreSQL quand la connexion sera disponible.

## Lecture seule

Le trait `ReadOnlyBusinessModel` bloque `save`, `update`, `delete`, `forceDelete`, `increment` et `decrement` par `LogicException`. Cette protection est un garde-fou applicatif ; les privilèges PostgreSQL read-only restent la garantie principale et ne sont pas remplacés par le trait.

## Tests exécutés

```text
php artisan test
16 tests passed, 80 assertions

vendor\\bin\\pint --test
passed
```

Les tests couvrent les tables, connexions, timestamps, relations, casts décimaux, enums, fournisseurs homonymes, absence de clé artificielle sur `ExchangeRate`, rejet des écritures et recherche composite date/devise.

Le test du repository utilise une base SQLite éphémère en mémoire uniquement pour vérifier la stratégie de requête ; il ne touche pas PostgreSQL et ne crée aucune migration du projet.

## Limite et étape suivante

La lecture réelle des six tables, la confirmation des types NUMERIC, la nullabilité, les clés étrangères, les contraintes et la colonne `etoiles`/`étoiles` restent bloquées par l’absence d’identifiants PostgreSQL. Aucun résultat de données réelles n’est déclaré dans cette phase.

