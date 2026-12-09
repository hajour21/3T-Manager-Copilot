<?php

namespace App\Services;

use App\DTOs\BusinessResult;

final class HotelService
{
    public function ranking(iterable $bookings): BusinessResult
    {
        $counts = [];
        foreach ($bookings as $booking) {
            $row = is_object($booking) ? $booking->toArray() : $booking;
            if (($row['hotel_id'] ?? null) === null) {
                continue;
            }
            $key = (string) $row['hotel_id'];
            $counts[$key] = ($counts[$key] ?? 0) + 1;
        }
        arsort($counts);

        return new BusinessResult($counts, ['indicator' => 'Classement hôtels', 'unit' => 'réservations hôtel', 'source' => 'PostgreSQL / repositories', 'warnings' => []]);
    }
}
