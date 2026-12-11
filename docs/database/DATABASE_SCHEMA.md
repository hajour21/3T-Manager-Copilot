# Schéma PostgreSQL réel

La base métier est initialisée par `docker/postgres/business-init/001_schema.sql` et enrichie par `003_analytics.psql`. La base application est distincte et porte les migrations Laravel.

## Tables métier

| Table | Colonnes principales | Clés |
|---|---|---|
| agencies | id, nom, segment, ville | PK id |
| clients | id, type, pays | PK id |
| fournisseurs | id, nom, type, pays | PK id |
| hotels | id, nom, ville, etoiles, fournisseur_id | PK id, FK fournisseur |
| exchange_rates | date_taux, devise, taux_tnd | PK composite date_taux/devise |
| bookings | id, dates, produit, statut, canal, FK agence/client/fournisseur/hôtel, prix, devise | PK id, FKs, checks |

## Volumes observés dans la base active

| Table | Lignes |
|---|---:|
| agencies | 3 |
| clients | 250 |
| fournisseurs | 10 |
| hotels | 30 |
| bookings | 1000 |
| exchange_rates | 1095 |

Périodes observées : `date_creation` du 2025-12-01 au 2026-11-29 ; `date_service` du 2025-12-08 au 2027-02-14.

## Contraintes

Les produits sont limités à `hotel`, `vol`, `transfert`, les canaux à `B2B`, `B2C`, les devises à `EUR`, `USD`, `TND`. Les dates et prix disposent de contrôles CHECK. Le rôle `copilot_readonly` est limité à SELECT et possède une transaction read-only.
