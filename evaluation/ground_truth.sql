-- Independent reference queries. Run only on an isolated read-only evaluation DB.
-- No query in this file is executed by Laravel and no production data is changed.
-- The evaluator fixes reference_date = DATE '2026-08-15'.
SELECT COUNT(*) AS bookings_this_week FROM bookings WHERE date_creation BETWEEN DATE '2026-08-10' AND DATE '2026-08-15';
SELECT statut, COUNT(*) FROM bookings GROUP BY statut;
SELECT produit, COUNT(*) FROM bookings WHERE date_creation BETWEEN DATE '2026-08-01' AND DATE '2026-08-15' GROUP BY produit;
SELECT fournisseur_id, SUM(prix_vente) FROM bookings WHERE date_creation BETWEEN DATE '2026-07-01' AND DATE '2026-09-30' GROUP BY fournisseur_id;
SELECT canal, COUNT(*) FILTER (WHERE statut = 'annulée') * 100.0 / NULLIF(COUNT(*), 0) AS cancellation_rate FROM bookings GROUP BY canal;
SELECT produit, COUNT(*) FILTER (WHERE statut = 'annulée') * 100.0 / NULLIF(COUNT(*), 0) AS cancellation_rate FROM bookings GROUP BY produit;
SELECT agence_id, COUNT(*) FROM bookings GROUP BY agence_id ORDER BY agence_id;
SELECT fournisseur_id, COUNT(*) FROM bookings WHERE statut = 'annulée' GROUP BY fournisseur_id ORDER BY COUNT(*) DESC;
SELECT devise, SUM(prix_vente) FROM bookings GROUP BY devise ORDER BY devise;
SELECT COUNT(*) FROM bookings WHERE statut = 'confirmée';
SELECT date_creation::date, SUM(prix_vente) FROM bookings WHERE produit = 'transfert' GROUP BY date_creation::date ORDER BY date_creation;
SELECT h.id, h.nom, COUNT(b.id) FROM hotels h LEFT JOIN bookings b ON b.hotel_id = h.id WHERE h.ville = 'Hammamet' GROUP BY h.id, h.nom ORDER BY COUNT(b.id) DESC LIMIT 5;
SELECT date_service::date, COUNT(*) FROM bookings GROUP BY date_service::date ORDER BY date_service;
-- Monetary queries must join exchange_rates twice on the same date_taux and use NUMERIC.
SELECT SUM(b.prix_vente * source.taux_tnd / target.taux_tnd) AS revenue_tnd FROM bookings b JOIN exchange_rates source ON source.date_taux=b.date_creation AND source.devise=b.devise JOIN exchange_rates target ON target.date_taux=b.date_creation AND target.devise='TND';
