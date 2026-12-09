-- 3T Manager Copilot - contrôles PostgreSQL en lecture seule.
-- Cette script ne contient aucune instruction INSERT, UPDATE, DELETE, DDL ou TRUNCATE.
-- À exécuter uniquement avec un rôle de lecture sur 3t_manager_copilot.

SELECT 'agencies_count' AS check_name, COUNT(*) AS observed, 3 AS expected FROM agencies;
SELECT 'clients_count', COUNT(*), 250 FROM clients;
SELECT 'fournisseurs_count', COUNT(*), 10 FROM fournisseurs;
SELECT 'hotels_count', COUNT(*), 30 FROM hotels;
SELECT 'exchange_rates_count', COUNT(*), 1095 FROM exchange_rates;
SELECT 'bookings_count', COUNT(*), 1000 FROM bookings;

SELECT 'duplicate_ids' AS check_name, COUNT(*) AS violations FROM (
    SELECT id FROM agencies GROUP BY id HAVING COUNT(*) > 1
    UNION ALL SELECT id FROM clients GROUP BY id HAVING COUNT(*) > 1
    UNION ALL SELECT id FROM fournisseurs GROUP BY id HAVING COUNT(*) > 1
    UNION ALL SELECT id FROM hotels GROUP BY id HAVING COUNT(*) > 1
    UNION ALL SELECT id FROM bookings GROUP BY id HAVING COUNT(*) > 1
) duplicates;

SELECT 'invalid_agency_references', COUNT(*) FROM bookings b
LEFT JOIN agencies a ON a.id = b.agence_id WHERE a.id IS NULL;
SELECT 'invalid_client_references', COUNT(*) FROM bookings b
LEFT JOIN clients c ON c.id = b.client_id WHERE c.id IS NULL;
SELECT 'invalid_supplier_references', COUNT(*) FROM bookings b
LEFT JOIN fournisseurs f ON f.id = b.fournisseur_id WHERE f.id IS NULL;
SELECT 'invalid_hotel_references', COUNT(*) FROM bookings b
LEFT JOIN hotels h ON h.id = b.hotel_id WHERE b.hotel_id IS NOT NULL AND h.id IS NULL;
SELECT 'hotel_supplier_inconsistency', COUNT(*) FROM bookings b
JOIN hotels h ON h.id = b.hotel_id
WHERE b.hotel_id IS NOT NULL AND b.fournisseur_id <> h.fournisseur_id;

SELECT 'missing_exchange_rates', COUNT(*) FROM bookings b
LEFT JOIN exchange_rates r ON r.date_taux = b.date_creation AND r.devise = b.devise
WHERE r.date_taux IS NULL;
SELECT 'non_positive_exchange_rates', COUNT(*) FROM exchange_rates WHERE taux_tnd <= 0;
SELECT 'tnd_rates_not_one', COUNT(*) FROM exchange_rates WHERE devise = 'TND' AND taux_tnd <> 1;
SELECT 'incoherent_dates', COUNT(*) FROM bookings WHERE date_creation > date_service;
SELECT 'invalid_net_prices', COUNT(*) FROM bookings WHERE prix_net < 0;
SELECT 'incoherent_sale_prices', COUNT(*) FROM bookings WHERE prix_vente < prix_net;
SELECT 'invalid_products', COUNT(*) FROM bookings
WHERE LOWER(produit) NOT IN ('hotel', 'transfert', 'vol');
SELECT 'invalid_statuses', COUNT(*) FROM bookings
WHERE LOWER(statut) NOT IN ('confirmée', 'annulée', 'confirmee', 'annulee');
SELECT 'invalid_channels', COUNT(*) FROM bookings
WHERE UPPER(canal) NOT IN ('B2B', 'B2C');
SELECT 'invalid_currencies', COUNT(*) FROM bookings
WHERE UPPER(devise) NOT IN ('TND', 'EUR', 'USD');

SELECT 'hotels_absent_from_hotel_bookings', COUNT(*) FROM hotels h
WHERE NOT EXISTS (SELECT 1 FROM bookings b WHERE LOWER(b.produit) = 'hotel' AND b.hotel_id = h.id);
SELECT 'hotels_on_non_hotel_products', COUNT(*) FROM bookings
WHERE hotel_id IS NOT NULL AND LOWER(produit) <> 'hotel';
SELECT 'booking_month_coverage', COUNT(DISTINCT DATE_TRUNC('month', date_service)) FROM bookings;
SELECT 'exchange_rate_min_date', MIN(date_taux) FROM exchange_rates;
SELECT 'exchange_rate_max_date', MAX(date_taux) FROM exchange_rates;
SELECT 'exchange_rate_distinct_dates', COUNT(DISTINCT date_taux) FROM exchange_rates;
SELECT 'dates_without_three_currencies', COUNT(*) FROM (
    SELECT date_taux FROM exchange_rates GROUP BY date_taux
    HAVING COUNT(DISTINCT devise) <> 3
) dates;
SELECT 'destination_count', COUNT(DISTINCT ville) FROM hotels;
SELECT 'supplier_homonym_groups', COUNT(*) FROM (
    SELECT nom FROM fournisseurs GROUP BY nom HAVING COUNT(*) > 1
) names;
SELECT 'monthly_distribution', COUNT(DISTINCT monthly_count) FROM (
    SELECT DATE_TRUNC('month', date_service), COUNT(*) AS monthly_count
    FROM bookings GROUP BY DATE_TRUNC('month', date_service)
) monthly;

-- Vérification documentaire de la colonne étoiles/etoiles sans supposer son accentuation.
SELECT table_name, column_name, data_type
FROM information_schema.columns
WHERE table_schema = 'public' AND table_name = 'hotels'
  AND column_name IN ('etoiles', 'étoiles');

