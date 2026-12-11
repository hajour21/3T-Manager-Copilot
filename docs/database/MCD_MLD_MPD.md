# MCD, MLD et MPD

## MCD reconstruit

Une agence, un client et un fournisseur peuvent être associés à plusieurs réservations. Un fournisseur peut posséder plusieurs hôtels. Une réservation peut être liée à un hôtel lorsqu'elle concerne un produit hôtelier. Un taux de change est identifié par une date et une devise.

## MLD

`AGENCIES(id, nom, segment, ville)` ; `CLIENTS(id, type, pays)` ; `FOURNISSEURS(id, nom, type, pays)` ; `HOTELS(id, nom, ville, etoiles, fournisseur_id FK)` ; `EXCHANGE_RATES(date_taux, devise, taux_tnd)` ; `BOOKINGS(id, ..., agence_id FK, client_id FK, fournisseur_id FK, hotel_id FK)`.

## MPD

Le MPD exact est la définition SQL de `001_schema.sql`, complétée par les index de dates, fournisseur et hôtel et les vues `analytics.v_bookings_enriched` et `analytics.v_exchange_rates`.
