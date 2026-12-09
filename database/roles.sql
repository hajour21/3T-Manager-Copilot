-- 3T Manager Copilot - préparation des rôles PostgreSQL
-- Script administratif à relire et appliquer séparément par un DBA.
-- Aucun mot de passe n'est stocké ici. Ne pas exécuter avec le compte runtime.

BEGIN;

DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'copilot_readonly') THEN
        CREATE ROLE copilot_readonly NOLOGIN;
    END IF;
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'powerbi_reader') THEN
        CREATE ROLE powerbi_reader NOLOGIN;
    END IF;
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'copilot_app') THEN
        CREATE ROLE copilot_app NOLOGIN;
    END IF;
END $$;

ALTER ROLE copilot_readonly NOSUPERUSER NOCREATEDB NOCREATEROLE NOREPLICATION NOBYPASSRLS;
ALTER ROLE powerbi_reader NOSUPERUSER NOCREATEDB NOCREATEROLE NOREPLICATION NOBYPASSRLS;
ALTER ROLE copilot_app NOSUPERUSER NOCREATEDB NOCREATEROLE NOREPLICATION NOBYPASSRLS;

REVOKE ALL ON DATABASE 3t_manager_copilot FROM PUBLIC;
REVOKE ALL ON SCHEMA public FROM PUBLIC;
GRANT CONNECT ON DATABASE 3t_manager_copilot TO copilot_readonly, powerbi_reader, copilot_app;
GRANT USAGE ON SCHEMA public TO copilot_readonly, powerbi_reader;

GRANT SELECT ON TABLE agencies, clients, fournisseurs, hotels, exchange_rates, bookings
    TO copilot_readonly;

ALTER ROLE copilot_readonly SET default_transaction_read_only = on;
ALTER ROLE copilot_readonly SET statement_timeout = '30000ms';
ALTER ROLE copilot_readonly SET lock_timeout = '5000ms';

-- Les vues Power BI doivent être créées séparément dans un schéma analytique dédié.
-- Exemple d'application après création des vues :
-- GRANT USAGE ON SCHEMA analytics TO powerbi_reader;
-- GRANT SELECT ON ALL TABLES IN SCHEMA analytics TO powerbi_reader;
-- ALTER DEFAULT PRIVILEGES IN SCHEMA analytics GRANT SELECT ON TABLES TO powerbi_reader;

-- Le rôle copilot_app ne reçoit des droits que sur le schéma technique dédié,
-- après création explicite de celui-ci par l'administrateur.
-- GRANT USAGE ON SCHEMA app_private TO copilot_app;
-- GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA app_private TO copilot_app;

COMMIT;

-- Vérification en lecture seule après application :
-- SELECT rolname, rolsuper, rolcreatedb, rolcreaterole, rolbypassrls FROM pg_roles
-- WHERE rolname IN ('copilot_readonly', 'powerbi_reader', 'copilot_app', 'public');
-- SELECT grantee, table_schema, table_name, privilege_type
-- FROM information_schema.role_table_grants
-- WHERE grantee IN ('copilot_readonly', 'powerbi_reader', 'copilot_app');
