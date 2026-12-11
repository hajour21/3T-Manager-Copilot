<?php

namespace App\Services\Business;

use Illuminate\Database\Connection;

final class BusinessDataValidator
{
    /** @return list<array{name: string, violations: int, critical: bool, detail: string}> */
    public function run(): array
    {
        $connection = app(BusinessDatabaseInspector::class)->connection();
        $checks = $this->checks($connection);
        $results = [];

        foreach ($checks as $check) {
            $row = $connection->selectOne($check['sql']);
            $results[] = [
                'name' => $check['name'],
                'violations' => (int) ($row->violations ?? 0),
                'critical' => $check['critical'],
                'detail' => $check['detail'],
            ];
        }

        return $results;
    }

    /** @return list<array{name: string, sql: string, critical: bool, detail: string}> */
    private function checks(Connection $connection): array
    {
        return [
            ['name' => 'agencies_count', 'sql' => 'SELECT ABS(COUNT(*) - 3) AS violations FROM agencies', 'critical' => true, 'detail' => 'agencies doit contenir 3 lignes'],
            ['name' => 'clients_count', 'sql' => 'SELECT ABS(COUNT(*) - 250) AS violations FROM clients', 'critical' => true, 'detail' => 'clients doit contenir 250 lignes'],
            ['name' => 'fournisseurs_count', 'sql' => 'SELECT ABS(COUNT(*) - 10) AS violations FROM fournisseurs', 'critical' => true, 'detail' => 'fournisseurs doit contenir 10 lignes'],
            ['name' => 'hotels_count', 'sql' => 'SELECT ABS(COUNT(*) - 30) AS violations FROM hotels', 'critical' => true, 'detail' => 'hotels doit contenir 30 lignes'],
            ['name' => 'exchange_rates_count', 'sql' => 'SELECT ABS(COUNT(*) - 1095) AS violations FROM exchange_rates', 'critical' => true, 'detail' => 'exchange_rates doit contenir 1095 lignes'],
            ['name' => 'bookings_count', 'sql' => 'SELECT ABS(COUNT(*) - 1000) AS violations FROM bookings', 'critical' => true, 'detail' => 'bookings doit contenir 1000 lignes'],
            ['name' => 'duplicate_ids', 'sql' => 'SELECT COUNT(*) AS violations FROM (SELECT id FROM agencies GROUP BY id HAVING COUNT(*) > 1 UNION ALL SELECT id FROM clients GROUP BY id HAVING COUNT(*) > 1 UNION ALL SELECT id FROM fournisseurs GROUP BY id HAVING COUNT(*) > 1 UNION ALL SELECT id FROM hotels GROUP BY id HAVING COUNT(*) > 1 UNION ALL SELECT id FROM bookings GROUP BY id HAVING COUNT(*) > 1) duplicates', 'critical' => true, 'detail' => 'identifiants dupliqués'],
            ['name' => 'invalid_agency_references', 'sql' => 'SELECT COUNT(*) AS violations FROM bookings b LEFT JOIN agencies a ON a.id = b.agence_id WHERE a.id IS NULL', 'critical' => true, 'detail' => 'bookings.agence_id doit référencer agencies.id'],
            ['name' => 'invalid_client_references', 'sql' => 'SELECT COUNT(*) AS violations FROM bookings b LEFT JOIN clients c ON c.id = b.client_id WHERE c.id IS NULL', 'critical' => true, 'detail' => 'bookings.client_id doit référencer clients.id'],
            ['name' => 'invalid_supplier_references', 'sql' => 'SELECT COUNT(*) AS violations FROM bookings b LEFT JOIN fournisseurs f ON f.id = b.fournisseur_id WHERE f.id IS NULL', 'critical' => true, 'detail' => 'bookings.fournisseur_id doit référencer fournisseurs.id'],
            ['name' => 'invalid_hotel_references', 'sql' => 'SELECT COUNT(*) AS violations FROM bookings b LEFT JOIN hotels h ON h.id = b.hotel_id WHERE b.hotel_id IS NOT NULL AND h.id IS NULL', 'critical' => true, 'detail' => 'bookings.hotel_id doit référencer hotels.id'],
            ['name' => 'hotel_supplier_inconsistency', 'sql' => 'SELECT COUNT(*) AS violations FROM bookings b JOIN hotels h ON h.id = b.hotel_id WHERE b.hotel_id IS NOT NULL AND b.fournisseur_id <> h.fournisseur_id', 'critical' => true, 'detail' => 'le fournisseur du booking hôtel doit correspondre à celui de l’hôtel'],
            ['name' => 'missing_exchange_rates', 'sql' => 'SELECT COUNT(*) AS violations FROM bookings b LEFT JOIN exchange_rates r ON r.date_taux = b.date_creation AND r.devise = b.devise WHERE r.date_taux IS NULL', 'critical' => true, 'detail' => 'un taux doit exister pour date_creation et devise'],
            ['name' => 'non_positive_exchange_rates', 'sql' => 'SELECT COUNT(*) AS violations FROM exchange_rates WHERE taux_tnd <= 0', 'critical' => true, 'detail' => 'les taux doivent être strictement positifs'],
            ['name' => 'tnd_rates_not_one', 'sql' => "SELECT COUNT(*) AS violations FROM exchange_rates WHERE devise = 'TND' AND taux_tnd <> 1", 'critical' => true, 'detail' => 'le taux TND doit être égal à 1'],
            ['name' => 'incoherent_dates', 'sql' => 'SELECT COUNT(*) AS violations FROM bookings WHERE date_creation > date_service', 'critical' => true, 'detail' => 'date_creation doit être antérieure ou égale à date_service'],
            ['name' => 'invalid_net_prices', 'sql' => 'SELECT COUNT(*) AS violations FROM bookings WHERE prix_net < 0', 'critical' => true, 'detail' => 'prix_net ne peut pas être négatif'],
            ['name' => 'incoherent_sale_prices', 'sql' => 'SELECT COUNT(*) AS violations FROM bookings WHERE prix_vente < prix_net', 'critical' => true, 'detail' => 'prix_vente doit être supérieur ou égal à prix_net'],
            ['name' => 'invalid_products', 'sql' => "SELECT COUNT(*) AS violations FROM bookings WHERE LOWER(produit) NOT IN ('hotel', 'transfert', 'vol')", 'critical' => true, 'detail' => 'produit doit être hotel, transfert ou vol'],
            ['name' => 'invalid_statuses', 'sql' => "SELECT COUNT(*) AS violations FROM bookings WHERE LOWER(statut) NOT IN ('confirmée', 'annulée', 'confirmee', 'annulee')", 'critical' => true, 'detail' => 'statut doit être confirmé ou annulé'],
            ['name' => 'invalid_channels', 'sql' => "SELECT COUNT(*) AS violations FROM bookings WHERE UPPER(canal) NOT IN ('B2B', 'B2C')", 'critical' => true, 'detail' => 'canal doit être B2B ou B2C'],
            ['name' => 'invalid_currencies', 'sql' => "SELECT COUNT(*) AS violations FROM bookings WHERE UPPER(devise) NOT IN ('TND', 'EUR', 'USD')", 'critical' => true, 'detail' => 'devise doit être TND, EUR ou USD'],
            ['name' => 'hotels_absent_from_hotel_bookings', 'sql' => "SELECT COUNT(*) AS violations FROM hotels h WHERE NOT EXISTS (SELECT 1 FROM bookings b WHERE LOWER(b.produit) = 'hotel' AND b.hotel_id = h.id)", 'critical' => false, 'detail' => 'hôtels sans réservation de type hotel'],
            ['name' => 'hotels_on_non_hotel_products', 'sql' => "SELECT COUNT(*) AS violations FROM bookings WHERE hotel_id IS NOT NULL AND LOWER(produit) <> 'hotel'", 'critical' => true, 'detail' => 'un hôtel ne doit pas être associé à un vol ou transfert'],
            ['name' => 'booking_month_coverage', 'sql' => "SELECT CASE WHEN COUNT(DISTINCT DATE_TRUNC('month', date_creation)) = 12 THEN 0 ELSE 1 END AS violations FROM bookings", 'critical' => true, 'detail' => 'date_creation des bookings doit couvrir 12 mois'],
            ['name' => 'exchange_rate_date_coverage', 'sql' => "SELECT CASE WHEN MIN(date_taux) = DATE '2025-12-01' AND MAX(date_taux) = DATE '2026-11-30' AND COUNT(DISTINCT date_taux) = 365 THEN 0 ELSE 1 END AS violations FROM exchange_rates", 'critical' => true, 'detail' => 'exchange_rates doit couvrir du 01/12/2025 au 30/11/2026'],
            ['name' => 'three_currencies_per_date', 'sql' => 'SELECT COUNT(*) AS violations FROM (SELECT date_taux FROM exchange_rates GROUP BY date_taux HAVING COUNT(DISTINCT devise) <> 3) dates', 'critical' => true, 'detail' => 'trois devises doivent être présentes chaque jour'],
            ['name' => 'destination_count', 'sql' => 'SELECT ABS(COUNT(DISTINCT ville) - 5) AS violations FROM hotels', 'critical' => false, 'detail' => 'le dataset attendu contient 5 destinations'],
            ['name' => 'supplier_homonyms', 'sql' => 'SELECT CASE WHEN COUNT(*) > 0 THEN 0 ELSE 1 END AS violations FROM (SELECT nom FROM fournisseurs GROUP BY nom HAVING COUNT(*) > 1) names', 'critical' => false, 'detail' => 'au moins un nom de fournisseur homonyme est attendu'],
            ['name' => 'seasonal_distribution', 'sql' => "SELECT CASE WHEN COUNT(DISTINCT monthly_count) > 1 THEN 0 ELSE 1 END AS violations FROM (SELECT DATE_TRUNC('month', date_service), COUNT(*) AS monthly_count FROM bookings GROUP BY DATE_TRUNC('month', date_service)) monthly", 'critical' => false, 'detail' => 'la distribution mensuelle doit présenter une variation'],
        ];
    }
}
