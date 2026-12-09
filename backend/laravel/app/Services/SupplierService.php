<?php

namespace App\Services;

use App\DTOs\BusinessResult;

final class SupplierService
{
    public function ranking(iterable $bookings, string $criterion = 'count'): BusinessResult
    {
        $totals = [];
        foreach ($bookings as $booking) {
            $row = is_object($booking) ? $booking->toArray() : $booking;
            $key = (string) ($row['fournisseur_id'] ?? 'inconnu');
            $value = $criterion === 'sales' ? $this->cents((string) ($row['prix_vente'] ?? '0')) : 1;
            $totals[$key] = ($totals[$key] ?? 0) + $value;
        }
        arsort($totals);

        return new BusinessResult($totals, ['indicator' => 'Classement fournisseurs', 'criterion' => $criterion, 'unit' => $criterion === 'sales' ? 'devise' : 'réservations', 'source' => 'PostgreSQL / repositories', 'warnings' => []]);
    }

    private function cents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', trim($amount), 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');
    }
}
