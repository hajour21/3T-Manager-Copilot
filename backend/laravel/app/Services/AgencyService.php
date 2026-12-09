<?php

namespace App\Services;

use App\DTOs\BusinessResult;

final class AgencyService
{
    public function ranking(iterable $bookings): BusinessResult
    {
        $counts = [];
        foreach ($bookings as $booking) {
            $row = is_object($booking) ? $booking->toArray() : $booking;
            $key = (string) ($row['agence_id'] ?? 'inconnu');
            $counts[$key] = ($counts[$key] ?? 0) + 1;
        }
        arsort($counts);

        return new BusinessResult($counts, ['indicator' => 'Classement agences', 'unit' => 'réservations', 'source' => 'PostgreSQL / repositories', 'warnings' => []]);
    }
}
