<?php

namespace App\Repositories;

use App\Enums\DateReference;
use App\Models\Booking;
use App\Security\BusinessQueryLimits;
use App\Security\QueryAllowList;
use Illuminate\Database\Eloquent\Builder;
use InvalidArgumentException;

final class BookingRepository extends AbstractBusinessRepository
{
    private const GROUPINGS = [
        'day' => 'date_service', 'week' => 'date_service', 'month' => 'date_service',
        'quarter' => 'date_service', 'year' => 'date_service', 'product' => 'produit',
        'agency' => 'agence_id', 'supplier' => 'fournisseur_id', 'channel' => 'canal',
        'status' => 'statut',
    ];

    protected function modelClass(): string
    {
        return Booking::class;
    }

    public function filter(array $filters = []): Builder
    {
        $query = $this->query();
        $hotelCity = $filters['hotel_city'] ?? $filters['destination'] ?? null;
        $hotelName = $filters['hotel_name'] ?? null;
        $clientCountry = $filters['client_country'] ?? null;
        $reference = $filters['date_reference'] ?? DateReference::DATE_SERVICE->value;

        if (! in_array($reference, array_column(DateReference::cases(), 'value'), true)) {
            throw new InvalidArgumentException('Référence de date non autorisée.');
        }

        $dateColumn = QueryAllowList::column($reference);
        $query->when(isset($filters['date_from']), fn (Builder $q) => $q->whereDate($dateColumn, '>=', $filters['date_from']))
            ->when(isset($filters['date_to']), fn (Builder $q) => $q->whereDate($dateColumn, '<=', $filters['date_to']))
            ->when(isset($filters['produit']), fn (Builder $q) => $q->where('produit', $filters['produit']))
            ->when(isset($filters['statut']), fn (Builder $q) => $q->where('statut', $filters['statut']))
            ->when(isset($filters['canal']), fn (Builder $q) => $q->where('canal', $filters['canal']))
            ->when(isset($filters['agence_id']), fn (Builder $q) => $q->where('agence_id', $filters['agence_id']))
            ->when(array_key_exists('agence_ids', $filters), fn (Builder $q) => $q->whereIn('agence_id', array_map('intval', (array) $filters['agence_ids'])))
            ->when(isset($filters['client_id']), fn (Builder $q) => $q->where('client_id', $filters['client_id']))
            ->when(isset($filters['fournisseur_id']), fn (Builder $q) => $q->where('fournisseur_id', $filters['fournisseur_id']))
            ->when(isset($filters['hotel_id']), fn (Builder $q) => $q->where('hotel_id', $filters['hotel_id']))
            ->when(isset($filters['devise']), fn (Builder $q) => $q->where('devise', $filters['devise']))
            ->orderBy('bookings.date_service')->orderBy('bookings.id');

        if ($clientCountry !== null) {
            $query->join('clients', 'clients.id', '=', 'bookings.client_id')
                ->whereRaw("translate(LOWER(TRIM(clients.pays)), 'àáâäãåèéêëìíîïòóôöõùúûüýÿç', 'aaaaaaeeeeiiiiooooouuuuyyc') = translate(LOWER(TRIM(?)), 'àáâäãåèéêëìíîïòóôöõùúûüýÿç', 'aaaaaaeeeeiiiiooooouuuuyyc')", [$clientCountry]);
        }

        if (array_key_exists('destination', $filters) && $hotelCity === null) {
            throw new InvalidArgumentException('Le schéma vérifié ne contient pas de colonne destination.');
        }

        if ($hotelName !== null && $hotelCity === null) {
            $query->join('hotels', 'hotels.id', '=', 'bookings.hotel_id');
        }

        if ($hotelCity !== null) {
            // Destinations are represented by hotels.ville in the verified schema.
            $query->join('hotels', 'hotels.id', '=', 'bookings.hotel_id')
                ->whereRaw("translate(LOWER(TRIM(hotels.ville)), 'àáâäãåèéêëìíîïòóôöõùúûüýÿç', 'aaaaaaeeeeiiiiooooouuuuyyc') = translate(LOWER(TRIM(?)), 'àáâäãåèéêëìíîïòóôöõùúûüýÿç', 'aaaaaaeeeeiiiiooooouuuuyyc')", [$hotelCity]);
        }

        if ($hotelName !== null) {
            $query->whereRaw('LOWER(TRIM(hotels.nom)) = LOWER(TRIM(?))', [$hotelName]);
        }

        return $query;
    }

    public function grouped(string $grouping, array $filters = []): Builder
    {
        if (! isset(self::GROUPINGS[$grouping])) {
            throw new InvalidArgumentException('Regroupement de réservation non autorisé.');
        }

        BusinessQueryLimits::groupings([$grouping]);
        $query = $this->filter($filters);
        // filter() uses a deterministic detail ordering. Aggregated PostgreSQL
        // queries cannot keep that ORDER BY unless the ordered column is grouped.
        $query->reorder();
        $column = self::GROUPINGS[$grouping];

        if (in_array($grouping, ['day', 'week', 'month', 'quarter', 'year'], true)) {
            $query->selectRaw("DATE_TRUNC('$grouping', $column) AS period, COUNT(*) AS booking_count")
                ->groupByRaw("DATE_TRUNC('$grouping', $column)")
                ->orderBy('period');
        } else {
            $query->select($column)->selectRaw('COUNT(*) AS booking_count')
                ->groupBy($column)->orderBy($column);
        }

        return $query;
    }
}
