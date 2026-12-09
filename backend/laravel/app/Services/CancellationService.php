<?php

namespace App\Services;

use App\DTOs\BusinessResult;

final class CancellationService
{
    public function rate(iterable $bookings): BusinessResult
    {
        $total = 0;
        $cancelled = 0;
        foreach ($bookings as $booking) {
            $row = is_object($booking) ? $booking->toArray() : $booking;
            $total++;
            $cancelled += (($row['statut'] ?? null) === 'annulée') ? 1 : 0;
        }

        return new BusinessResult(
            ['cancelled' => $cancelled, 'total' => $total, 'rate_percent' => $total === 0 ? 0.0 : round($cancelled / $total * 100, 2)],
            ['indicator' => 'Taux d’annulation', 'unit' => '%', 'source' => 'PostgreSQL / repositories', 'warnings' => $total === 0 ? ['Aucune réservation éligible.'] : []],
        );
    }
}
