-- 3T Manager Copilot - couche analytique en lecture seule
-- DDL à appliquer séparément par un administrateur sur un environnement isolé.
-- Ne crée ni ne modifie les six tables métier et ne charge aucune donnée.

BEGIN;
CREATE SCHEMA IF NOT EXISTS analytics;

CREATE OR REPLACE VIEW analytics.v_bookings_enriched AS
SELECT b.id AS booking_id, b.date_creation, b.date_service, b.produit, b.statut, b.canal,
       b.agence_id, a.nom AS agence_nom, a.segment AS agence_segment, a.ville AS agence_ville,
       b.client_id, c.type AS client_type, c.pays AS client_pays,
       b.fournisseur_id, f.nom AS fournisseur_nom, f.pays AS fournisseur_pays, f.type AS fournisseur_type,
       b.hotel_id, h.nom AS hotel_nom, h.ville AS hotel_ville, h.etoiles AS hotel_etoiles,
       NULL::text AS destination, b.prix_net, b.prix_vente, b.devise
FROM bookings b
LEFT JOIN agencies a ON a.id = b.agence_id
LEFT JOIN clients c ON c.id = b.client_id
LEFT JOIN fournisseurs f ON f.id = b.fournisseur_id
LEFT JOIN hotels h ON h.id = b.hotel_id;

CREATE OR REPLACE VIEW analytics.v_bookings_financial AS
SELECT b.id AS booking_id, b.date_creation, b.date_service, b.produit, b.statut, b.canal,
       b.agence_id, b.fournisseur_id, b.hotel_id, b.devise AS devise_originale,
       b.prix_net AS prix_net_original, b.prix_vente AS prix_vente_original,
       CASE WHEN b.devise = 'TND' THEN 1::numeric ELSE er.taux_tnd END AS taux_tnd,
       CASE WHEN b.devise = 'TND' THEN b.prix_net ELSE b.prix_net * er.taux_tnd END AS prix_net_tnd,
       CASE WHEN b.devise = 'TND' THEN b.prix_vente ELSE b.prix_vente * er.taux_tnd END AS prix_vente_tnd,
       CASE WHEN b.devise = 'TND' THEN b.prix_vente - b.prix_net
            WHEN er.taux_tnd IS NULL THEN NULL
            ELSE (b.prix_vente - b.prix_net) * er.taux_tnd END AS marge_tnd
FROM bookings b
LEFT JOIN exchange_rates er ON er.date_taux = b.date_creation AND er.devise = b.devise;

CREATE OR REPLACE VIEW analytics.v_agencies AS SELECT id AS agency_id, nom, segment, ville FROM agencies;
CREATE OR REPLACE VIEW analytics.v_suppliers AS SELECT id AS supplier_id, nom, type, pays FROM fournisseurs;
CREATE OR REPLACE VIEW analytics.v_hotels_destinations AS
SELECT h.id AS hotel_id, h.nom AS hotel_nom, h.ville, h.etoiles, h.fournisseur_id,
       f.nom AS fournisseur_nom, NULL::text AS destination
FROM hotels h LEFT JOIN fournisseurs f ON f.id = h.fournisseur_id;
CREATE OR REPLACE VIEW analytics.v_exchange_rates AS SELECT date_taux, devise, taux_tnd FROM exchange_rates;

CREATE OR REPLACE VIEW analytics.v_calendar AS
WITH bounds AS (
    SELECT LEAST(MIN(date_creation), MIN(date_service)) AS date_min,
           GREATEST(MAX(date_creation), MAX(date_service)) AS date_max FROM bookings
)
SELECT d::date AS date, EXTRACT(YEAR FROM d)::integer AS year,
       EXTRACT(QUARTER FROM d)::integer AS quarter, TO_CHAR(d, 'YYYY-MM') AS month,
       EXTRACT(MONTH FROM d)::integer AS month_number, EXTRACT(WEEK FROM d)::integer AS week,
       EXTRACT(ISODOW FROM d)::integer AS day
FROM bounds, generate_series(bounds.date_min, bounds.date_max, interval '1 day') AS d;

COMMIT;
