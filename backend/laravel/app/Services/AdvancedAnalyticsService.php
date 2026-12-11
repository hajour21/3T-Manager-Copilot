<?php

namespace App\Services;

use App\Repositories\BookingRepository;
use App\Models\Agency;
use Illuminate\Support\Collection;

final class AdvancedAnalyticsService
{
    public function __construct(
        private readonly BookingRepository $bookings,
        private readonly FinancialService $financial,
        private readonly CurrencyService $currency,
    ) {}

    public function comparePeriods(array $current, array $previous, string $currency = 'TND'): array
    {
        return [
            'current' => $this->financial->summarize($this->bookings->filter($current)->get(), $currency)->toArray(),
            'previous' => $this->financial->summarize($this->bookings->filter($previous)->get(), $currency)->toArray(),
        ];
    }

    public function financialRanking(array $filters, string $dimension, string $currency = 'TND'): array
    {
        if ($dimension === 'agency' && isset($filters['agency_city'])) {
            $city = (string) $filters['agency_city'];
            unset($filters['agency_city']);
            $filters['agence_ids'] = Agency::query()
                ->whereRaw('LOWER(TRIM(ville)) = LOWER(TRIM(?))', [$city])
                ->pluck('id')->map(fn ($id): int => (int) $id)->all();
        }
        $column = ['supplier' => 'fournisseur_id', 'agency' => 'agence_id'][$dimension] ?? throw new \InvalidArgumentException('Dimension financière non autorisée.');
        $groups = $this->bookings->filter($filters)->get()->groupBy($column);
        $agencyNames = [];
        if ($dimension === 'agency') {
            $agencyNames = Agency::query()->whereIn('id', $groups->keys()->map(fn ($id): int => (int) $id)->all())
                ->pluck('nom', 'id')->mapWithKeys(fn ($name, $id): array => [(int) $id => (string) $name])->all();
        }
        $rows = [];
        foreach ($groups as $id => $items) {
            $summary = $this->financial->summarize($items, $currency)->toArray();
            $data = $summary['value'] ?? $summary;
            $row = ['id' => (int) $id, 'revenue' => $data['revenue'] ?? '0.00', 'gross_margin' => $data['gross_margin'] ?? '0.00', 'bookings' => $items->count()];
            if ($dimension === 'agency') {
                $row['agency'] = $agencyNames[(int) $id] ?? ('Agence ' . $id);
            }
            $rows[] = $row;
        }
        usort($rows, fn (array $a, array $b): int => bccomp((string) $b['revenue'], (string) $a['revenue'], 2));
        return ['dimension' => $dimension, 'currency' => $currency, 'rows' => $rows];
    }

    public function customerBreakdown(array $filters): array
    {
        $rows = $this->bookings->filter($filters)->reorder()->join('clients', 'clients.id', '=', 'bookings.client_id')->select('clients.type', 'clients.pays')->selectRaw('COUNT(bookings.id) AS booking_count')->groupBy('clients.type', 'clients.pays')->orderByDesc('booking_count')->get();
        return ['rows' => $rows->map(fn ($row): array => $row->toArray())->all()];
    }

    public function hotelDestinations(array $filters): array
    {
        $statistic = (string) ($filters['destination_statistic'] ?? 'maximum');
        if (! in_array($statistic, ['all', 'average', 'minimum', 'maximum'], true)) {
            $statistic = 'maximum';
        }
        unset($filters['destination_statistic']);
        // Le classement demandé par le manager doit distinguer les hôtels,
        // pas additionner tous les établissements d'une même ville.
        $rows = $this->bookings->filter($filters)->reorder()->where('bookings.produit', 'hotel')->join('hotels', 'hotels.id', '=', 'bookings.hotel_id')->select('hotels.nom', 'hotels.ville')->selectRaw('COUNT(bookings.id) AS booking_count')->groupBy('hotels.id', 'hotels.nom', 'hotels.ville')->orderByDesc('booking_count')->get();
        $items = $rows->map(fn ($row): array => $row->toArray())->all();
        $counts = array_map(static fn (array $row): int => (int) $row['booking_count'], $items);
        $average = count($counts) === 0 ? '0.00' : number_format(array_sum($counts) / count($counts), 2, '.', '');
        $selected = null;
        if ($items !== []) {
            usort($items, static fn (array $a, array $b): int => (int) $b['booking_count'] <=> (int) $a['booking_count'] ?: strcmp((string) $a['ville'], (string) $b['ville']));
            $selected = $statistic === 'all' ? null : ($statistic === 'minimum' ? end($items) : $items[0]);
        }
        return ['rows' => $items, 'statistic' => $statistic, 'minimum' => $counts === [] ? null : min($counts), 'maximum' => $counts === [] ? null : max($counts), 'average' => $average, 'selected' => $selected];
    }

    public function financialTrends(array $filters, string $currency = 'TND'): array
    {
        $groups = $this->bookings->filter($filters)->get()->groupBy(fn ($booking): string => (string) $booking->date_creation->format('Y-m'));
        $rows = [];
        foreach ($groups as $period => $items) {
            $summary = $this->financial->summarize($items, $currency)->toArray();
            $data = $summary['value'] ?? $summary;
            $rows[] = ['period' => $period, 'revenue' => $data['revenue'] ?? '0.00', 'gross_margin' => $data['gross_margin'] ?? '0.00'];
        }
        ksort($rows);
        return ['currency' => $currency, 'rows' => array_values($rows)];
    }

    public function priceAnalysis(array $filters, string $field = 'prix_vente', string $statistic = 'average', string $currency = 'TND'): array
    {
        $field = in_array($field, ['prix_vente', 'prix_net'], true) ? $field : 'prix_vente';
        $statistic = in_array($statistic, ['average', 'minimum', 'maximum'], true) ? $statistic : 'average';
        $values = [];
        $groups = [];
        foreach ($this->bookings->filter($filters)->with('hotel')->limit(10000)->get() as $booking) {
            $raw = $booking->toArray();
            $amount = $this->currency->convert($raw['date_creation'], (string) ($raw[$field] ?? '0'), (string) $raw['devise'], $currency);
            if (! $amount->available) continue;
            $values[] = (float) $amount->amount;
            $product = (string) ($raw['produit'] ?? '');
            $isHotelScope = ($filters['produit'] ?? null) === 'hotel' || isset($filters['hotel_name'], $filters['hotel_city']);
            $key = $isHotelScope ? (string) ($booking->hotel?->nom ?? 'Hôtel non renseigné') : $product;
            $groups[$key]['values'][] = (float) $amount->amount;
            $groups[$key]['product'] = $product;
            $groups[$key]['destination'] = $booking->hotel?->ville;
        }
        $rows = [];
        foreach ($groups as $label => $group) {
            $groupValues = $group['values'];
            $rows[] = ['hotel' => ($group['product'] ?? '') === 'hotel' ? $label : null, 'destination' => $group['destination'] ?? null, 'price' => number_format(array_sum($groupValues) / count($groupValues), 2, '.', ''), 'minimum_price' => number_format(min($groupValues), 2, '.', ''), 'maximum_price' => number_format(max($groupValues), 2, '.', ''), 'currency' => $currency, 'product' => $group['product'], 'bookings' => count($groupValues)];
        }
        usort($rows, static fn (array $a, array $b): int => (float) $b['price'] <=> (float) $a['price']);
        $selected = $values === [] ? null : match ($statistic) {
            'minimum' => min($values),
            'maximum' => max($values),
            default => array_sum($values) / count($values),
        };
        return ['field' => $field, 'statistic' => $statistic, 'currency' => $currency, 'value' => $selected === null ? null : number_format($selected, 2, '.', ''), 'count' => count($values), 'rows' => array_slice($rows, 0, 100)];
    }

    public function cancellationBreakdown(array $filters, string $dimension): array
    {
        $column = ['channel' => 'canal', 'supplier' => 'fournisseur_id'][$dimension] ?? throw new \InvalidArgumentException('Dimension d’annulation non autorisée.');
        $rows = [];
        foreach ($this->bookings->filter($filters)->get()->groupBy($column) as $key => $items) {
            $total = $items->count();
            $cancelled = $items->filter(fn ($item): bool => (string) $item->getRawOriginal('statut') === 'annulée')->count();
            $rows[] = ['key' => (string) $key, 'total' => $total, 'cancelled' => $cancelled, 'rate_percent' => $total === 0 ? '0.00' : number_format($cancelled / $total * 100, 2, '.', '')];
        }
        return ['dimension' => $dimension, 'rows' => $rows];
    }
}
