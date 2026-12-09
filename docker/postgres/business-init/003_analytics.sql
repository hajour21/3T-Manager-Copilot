CREATE SCHEMA IF NOT EXISTS analytics;
CREATE OR REPLACE VIEW analytics.v_bookings_enriched AS
SELECT b.*, a.nom AS agence_nom, a.segment AS agence_segment, f.nom AS fournisseur_nom,
       f.pays AS fournisseur_pays, h.nom AS hotel_nom, h.ville AS destination
FROM bookings b LEFT JOIN agencies a ON a.id=b.agence_id
LEFT JOIN fournisseurs f ON f.id=b.fournisseur_id LEFT JOIN hotels h ON h.id=b.hotel_id;
CREATE OR REPLACE VIEW analytics.v_exchange_rates AS SELECT date_taux, devise, taux_tnd FROM exchange_rates;
CREATE ROLE copilot_readonly LOGIN PASSWORD :'readonly_password';
ALTER ROLE copilot_readonly NOSUPERUSER NOCREATEDB NOCREATEROLE NOREPLICATION NOBYPASSRLS;
GRANT CONNECT ON DATABASE 3t_manager_copilot TO copilot_readonly;
GRANT USAGE ON SCHEMA public, analytics TO copilot_readonly;
GRANT SELECT ON agencies, clients, fournisseurs, hotels, exchange_rates, bookings TO copilot_readonly;
GRANT SELECT ON ALL TABLES IN SCHEMA analytics TO copilot_readonly;
ALTER ROLE copilot_readonly SET default_transaction_read_only = on;
ALTER ROLE copilot_readonly SET statement_timeout = '30000ms';
