<?php

namespace App\Services;

use App\DTOs\BusinessResult;
use InvalidArgumentException;

final class BookingService
{
    public function distribution(iterable $bookings, string $field): BusinessResult
    {
        $allowed = ['produit', 'statut', 'canal', 'agence_id', 'fournisseur_id'];

        if (! in_array($field, $allowed, true)) {
            throw new InvalidArgumentException('Dimension de réservation non autorisée.');
        }

        $counts = [];
        foreach ($bookings as $booking) {
            $row = is_object($booking) ? $booking->toArray() : $booking;
            $key = (string) ($row[$field] ?? 'inconnu');
            $counts[$key] = ($counts[$key] ?? 0) + 1;
        }
        ksort($counts);

        return new BusinessResult($counts, $this->metadata('Répartition des réservations', 'réservations', ['dimension' => $field]));
    }

    public function compare(iterable $current, iterable $previous): BusinessResult
    {
        $currentCount = iterator_count($this->iterator($current));
        $previousCount = iterator_count($this->iterator($previous));
        $delta = $currentCount - $previousCount;
        $variation = $previousCount === 0 ? null : round(($delta / $previousCount) * 100, 2);

        return new BusinessResult(
            ['current' => $currentCount, 'previous' => $previousCount, 'delta' => $delta, 'variation_percent' => $variation],
            $this->metadata('Comparaison des réservations', 'réservations', ['warning' => $previousCount === 0 ? 'Période de comparaison vide.' : null]),
        );
    }

    private function iterator(iterable $items): \Traversable
    {
        yield from $items;
    }

    private function metadata(string $indicator, string $unit, array $extra = []): array
    {
        return array_merge([
            'indicator' => $indicator, 'period' => null, 'date_reference' => null,
            'scope' => null, 'statuses' => [], 'products' => [], 'channels' => [],
            'currency' => null, 'unit' => $unit, 'source' => 'PostgreSQL / repositories',
            'warnings' => [], 'coverage' => 'À préciser selon la période interrogée',
        ], $extra);
    }
}
