<?php

namespace App\Services;

use App\Repositories\BookingRepository;
use App\Models\Agency;
use App\Models\Client;
use App\Models\Supplier;
use App\Models\Hotel;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

final class ToolRegistryService
{
    public function __construct(
        private readonly BookingRepository $bookings,
        private readonly CurrencyService $currency,
        private readonly VisualizationService $visualizations,
        private readonly AdvancedAnalyticsService $advancedAnalytics,
    ) {}

    public function definitions(): array
    {
        return [
            'count_bookings' => ['description' => 'Compter les réservations filtrées.', 'parameters' => ['filters' => 'object'], 'result' => 'integer', 'limit' => ['max_rows' => 10000]],
            'aggregate_bookings' => ['description' => 'Agrégations contrôlées des réservations.', 'parameters' => ['dimension' => 'string', 'filters' => 'object'], 'result' => 'object', 'limit' => ['max_rows' => 10000]],
            'compare_periods' => ['description' => 'Comparer deux périodes validées.', 'parameters' => ['current' => 'object', 'previous' => 'object'], 'result' => 'object', 'limit' => ['max_rows' => 10000]],
            'get_revenue' => ['description' => 'Calculer le chiffre d’affaires via le service financier.', 'parameters' => ['filters' => 'object'], 'result' => 'decimal', 'limit' => ['max_rows' => 10000]],
            'get_margin' => ['description' => 'Calculer la marge via le service financier.', 'parameters' => ['filters' => 'object'], 'result' => 'decimal', 'limit' => ['max_rows' => 10000]],
            'rank_suppliers' => ['description' => 'Classer les fournisseurs.', 'parameters' => ['criterion' => 'string'], 'result' => 'array', 'limit' => ['max_rows' => 100]],
            'rank_hotels' => ['description' => 'Classer les hôtels.', 'parameters' => ['filters' => 'object'], 'result' => 'array', 'limit' => ['max_rows' => 100]],
            'compare_agencies' => ['description' => 'Comparer les agences autorisées.', 'parameters' => ['agency_ids' => 'array'], 'result' => 'object', 'limit' => ['max_rows' => 100]],
            'list_agencies' => ['description' => 'Lister les agences métier.', 'parameters' => [], 'result' => 'array', 'limit' => ['max_rows' => 100]],
            'count_agencies' => ['description' => 'Compter les agences.', 'parameters' => [], 'result' => 'integer', 'limit' => ['max_rows' => 100]],
            'get_cancellation_rate' => ['description' => 'Calculer le taux d’annulation.', 'parameters' => ['filters' => 'object'], 'result' => 'decimal', 'limit' => ['max_rows' => 10000]],
            'get_booking_trends' => ['description' => 'Calculer les tendances de réservation.', 'parameters' => ['grouping' => 'string', 'filters' => 'object'], 'result' => 'array', 'limit' => ['max_rows' => 10000]],
            'resolve_entity' => ['description' => 'Résoudre une entité parmi des candidats vérifiés.', 'parameters' => ['entity' => 'string', 'term' => 'string'], 'result' => 'array', 'limit' => ['max_rows' => 20]],
            'convert_currency' => ['description' => 'Convertir avec les taux de la même date.', 'parameters' => ['date' => 'date', 'amount' => 'decimal', 'source' => 'currency', 'target' => 'currency'], 'result' => 'object', 'limit' => ['max_rows' => 2]],
            'generate_visualization' => ['description' => 'Préparer une visualisation de résultats validés.', 'parameters' => ['type' => 'string', 'data' => 'array'], 'result' => 'object', 'limit' => ['max_rows' => 100]],
            'financial_ranking' => ['description' => 'Classement financier des fournisseurs ou agences.', 'parameters' => ['dimension' => 'string', 'filters' => 'object'], 'result' => 'array', 'limit' => ['max_rows' => 100]],
            'count_clients' => ['description' => 'Compter les clients par pays ou type.', 'parameters' => ['filters' => 'object'], 'result' => 'integer', 'limit' => ['max_rows' => 10000]],
            'count_suppliers' => ['description' => 'Compter les fournisseurs.', 'parameters' => ['filters' => 'object'], 'result' => 'integer', 'limit' => ['max_rows' => 10000]],
            'count_hotels' => ['description' => 'Compter les hôtels.', 'parameters' => ['filters' => 'object'], 'result' => 'integer', 'limit' => ['max_rows' => 10000]],
            'customer_breakdown' => ['description' => 'Analyse agrégée des clients par type et pays.', 'parameters' => ['filters' => 'object'], 'result' => 'array', 'limit' => ['max_rows' => 100]],
            'hotel_destinations' => ['description' => 'Destinations associées aux réservations hôtel.', 'parameters' => ['filters' => 'object'], 'result' => 'array', 'limit' => ['max_rows' => 100]],
            'financial_trends' => ['description' => 'Tendances financières mensuelles.', 'parameters' => ['filters' => 'object'], 'result' => 'array', 'limit' => ['max_rows' => 100]],
            'cancellation_breakdown' => ['description' => 'Annulations par canal ou fournisseur.', 'parameters' => ['dimension' => 'string', 'filters' => 'object'], 'result' => 'array', 'limit' => ['max_rows' => 100]],
            'price_analysis' => ['description' => 'Analyser les prix net ou vente avec conversion de devise.', 'parameters' => ['filters' => 'object', 'field' => 'string', 'statistic' => 'string', 'currency' => 'currency'], 'result' => 'object', 'limit' => ['max_rows' => 10000]],
        ];
    }

    public function execute(string $tool, array $parameters, array $scope = []): array
    {
        $definitions = $this->definitions();
        if (! isset($definitions[$tool])) {
            throw new InvalidArgumentException('Outil inconnu.');
        }
        if ($tool === 'convert_currency') {
            foreach (['date', 'amount', 'source', 'target'] as $required) {
                if (! isset($parameters[$required])) {
                    throw new InvalidArgumentException('Paramètre outil manquant.');
                }
            }

            return (array) $this->currency->convert($parameters['date'], (string) $parameters['amount'], $parameters['source'], $parameters['target']);
        }
        if ($tool === 'count_bookings') {
            $filters = $parameters['filters'] ?? [];
            $this->applyAgencyScope($filters, $scope);

            return ['count' => $this->bookings->filter($filters)->limit(10000)->count()];
        }
        if ($tool === 'list_agencies') {
            return ['rows' => Agency::query()->select(['id', 'nom', 'segment', 'ville'])->orderBy('nom')->limit(100)->get()->map(fn ($row): array => $row->toArray())->all()];
        }
        if ($tool === 'count_agencies') {
            return ['count' => Agency::query()->count()];
        }
        if ($tool === 'aggregate_bookings') {
            $filters = $parameters['filters'] ?? [];
            $this->applyAgencyScope($filters, $scope);
            $grouping = (string) ($parameters['grouping'] ?? $parameters['dimension'] ?? 'product');
            $rows = $this->bookings->grouped($grouping, $filters)->limit(10000)->get()->map(fn ($row): array => $row->toArray())->all();
            return ['rows' => $rows, 'grouping' => $grouping];
        }
        if (in_array($tool, ['get_revenue', 'get_margin'], true)) {
            $filters = $parameters['filters'] ?? [];
            $this->applyAgencyScope($filters, $scope);
            $currency = (string) ($parameters['currency'] ?? 'TND');
            return app(FinancialService::class)->summarize($this->bookings->filter($filters)->limit(10000)->get(), $currency, (bool) ($parameters['confirmed_only'] ?? true))->toArray();
        }
        if ($tool === 'get_cancellation_rate') {
            $filters = $parameters['filters'] ?? [];
            $this->applyAgencyScope($filters, $scope);
            return app(CancellationService::class)->rate($this->bookings->filter($filters)->limit(10000)->get())->toArray();
        }
        if ($tool === 'rank_suppliers') {
            $filters = $parameters['filters'] ?? [];
            $this->applyAgencyScope($filters, $scope);
            return app(SupplierService::class)->ranking($this->bookings->filter($filters)->limit(10000)->get(), (string) ($parameters['criterion'] ?? 'count'))->toArray();
        }
        if ($tool === 'rank_hotels') {
            $filters = $parameters['filters'] ?? [];
            $this->applyAgencyScope($filters, $scope);
            $city = $filters['hotel_city'] ?? null;
            unset($filters['hotel_city']);
            $query = $this->bookings->filter($filters)
                ->reorder()
                ->where('bookings.produit', 'hotel')
                ->whereNotNull('bookings.hotel_id')
                ->join('hotels', 'hotels.id', '=', 'bookings.hotel_id')
                ->when($city, fn ($builder) => $builder->whereRaw("translate(LOWER(TRIM(hotels.ville)), 'àáâäãåèéêëìíîïòóôöõùúûüýÿç', 'aaaaaaeeeeiiiiooooouuuuyyc') = translate(LOWER(TRIM(?)), 'àáâäãåèéêëìíîïòóôöõùúûüýÿç', 'aaaaaaeeeeiiiiooooouuuuyyc')", [$city]))
                ->select('hotels.id', 'hotels.nom', 'hotels.ville')
                ->selectRaw('COUNT(bookings.id) AS booking_count')
                ->groupBy('hotels.id', 'hotels.nom', 'hotels.ville')
                ->orderByDesc('booking_count')
                ->orderBy('hotels.nom')
                ->limit((int) ($parameters['limit'] ?? 5));

            return ['rows' => $query->get()->map(fn ($row): array => $row->toArray())->all(), 'limit' => (int) ($parameters['limit'] ?? 5)];
        }
        if ($tool === 'get_booking_trends') {
            $filters = $parameters['filters'] ?? [];
            $this->applyAgencyScope($filters, $scope);
            $grouping = (string) ($parameters['grouping'] ?? 'month');
            return ['rows' => $this->bookings->grouped($grouping, $filters)->limit(10000)->get()->map(fn ($row): array => $row->toArray())->all(), 'grouping' => $grouping];
        }
        if ($tool === 'compare_periods') {
            $current = $parameters['current'] ?? [];
            $previous = $parameters['previous'] ?? [];
            $this->applyAgencyScope($current, $scope);
            $this->applyAgencyScope($previous, $scope);
            return $this->advancedAnalytics->comparePeriods($current, $previous, (string) ($parameters['currency'] ?? 'TND'));
        }
        if ($tool === 'financial_ranking') {
            $filters = $parameters['filters'] ?? [];
            $this->applyAgencyScope($filters, $scope);
            return $this->advancedAnalytics->financialRanking($filters, (string) ($parameters['dimension'] ?? 'supplier'), (string) ($parameters['currency'] ?? 'TND'));
        }
        if ($tool === 'customer_breakdown') {
            $filters = $parameters['filters'] ?? [];
            $this->applyAgencyScope($filters, $scope);
            return $this->advancedAnalytics->customerBreakdown($filters);
        }
        if ($tool === 'count_clients') {
            $filters = $parameters['filters'] ?? [];
            $query = Client::query();
            if (isset($filters['client_country'])) {
                $query->whereRaw('LOWER(TRIM(pays)) = LOWER(TRIM(?))', [$filters['client_country']]);
            }
            if (isset($filters['client_type'])) {
                $query->where('type', $filters['client_type']);
            }
            if (isset($filters['hotel_city'])) {
                $query->join('bookings', 'bookings.client_id', '=', 'clients.id')
                    ->join('hotels', 'hotels.id', '=', 'bookings.hotel_id')
                    ->where('bookings.produit', 'hotel')
                    ->whereRaw("translate(LOWER(TRIM(hotels.ville)), 'àáâäãåèéêëìíîïòóôöõùúûüýÿç', 'aaaaaaeeeeiiiiooooouuuuyyc') = translate(LOWER(TRIM(?)), 'àáâäãåèéêëìíîïòóôöõùúûüýÿç', 'aaaaaaeeeeiiiiooooouuuuyyc')", [$filters['hotel_city']])
                    ->distinct('clients.id');
            }
            return ['count' => $query->count(), 'filters' => array_intersect_key($filters, array_flip(['client_country', 'client_type', 'hotel_city']))];
        }
        if ($tool === 'count_suppliers') {
            return ['count' => Supplier::query()->count()];
        }
        if ($tool === 'count_hotels') {
            $filters = $parameters['filters'] ?? [];
            $query = Hotel::query();
            if (isset($filters['hotel_city'])) {
                $query->whereRaw("translate(LOWER(TRIM(ville)), 'àáâäãåèéêëìíîïòóôöõùúûüýÿç', 'aaaaaaeeeeiiiiooooouuuuyyc') = translate(LOWER(TRIM(?)), 'àáâäãåèéêëìíîïòóôöõùúûüýÿç', 'aaaaaaeeeeiiiiooooouuuuyyc')", [$filters['hotel_city']]);
            }
            return ['count' => $query->count(), 'filters' => array_intersect_key($filters, array_flip(['hotel_city', 'fournisseur_id']))];
        }
        if ($tool === 'hotel_destinations') {
            $filters = $parameters['filters'] ?? [];
            $this->applyAgencyScope($filters, $scope);
            return $this->advancedAnalytics->hotelDestinations($filters);
        }
        if ($tool === 'financial_trends') {
            $filters = $parameters['filters'] ?? [];
            $this->applyAgencyScope($filters, $scope);
            return $this->advancedAnalytics->financialTrends($filters, (string) ($parameters['currency'] ?? 'TND'));
        }
        if ($tool === 'cancellation_breakdown') {
            $filters = $parameters['filters'] ?? [];
            $this->applyAgencyScope($filters, $scope);
            return $this->advancedAnalytics->cancellationBreakdown($filters, (string) ($parameters['dimension'] ?? 'channel'));
        }
        if ($tool === 'price_analysis') {
            $filters = $parameters['filters'] ?? [];
            $this->applyAgencyScope($filters, $scope);
            return $this->advancedAnalytics->priceAnalysis($filters, (string) ($parameters['field'] ?? 'prix_vente'), (string) ($parameters['statistic'] ?? 'average'), (string) ($parameters['currency'] ?? 'TND'));
        }
        if ($tool === 'generate_visualization') {
            return $this->visualization($parameters);
        }
        throw new InvalidArgumentException('Outil déclaré mais service d’exécution non activé.');
    }

    private function visualization(array $parameters): array
    {
        $this->assertNoExecutableMarkup($parameters);
        $kind = $parameters['kind'] ?? null;
        if ($kind === 'table') {
            if (! isset($parameters['title'], $parameters['columns'], $parameters['rows'])) {
                throw new InvalidArgumentException('Données de tableau manquantes.');
            }

            return $this->visualizations->table($parameters['title'], $parameters['columns'], $parameters['rows'], $parameters['options'] ?? [])->toArray();
        }
        if ($kind === 'chart') {
            foreach (['purpose', 'title', 'x_key', 'series', 'data'] as $required) {
                if (! array_key_exists($required, $parameters)) {
                    throw new InvalidArgumentException('Données de graphique manquantes.');
                }
            }

            return $this->visualizations->chart($parameters['purpose'], $parameters['title'], $parameters['x_key'], $parameters['series'], $parameters['data'], $parameters['options'] ?? [])->toArray();
        }
        throw new InvalidArgumentException('Type de restitution non autorisé.');
    }

    private function applyAgencyScope(array &$filters, array $scope): void
    {
        $allowed = $scope['agency_ids'] ?? null;
        if (! is_array($allowed)) {
            return;
        }

        $allowed = array_map('intval', $allowed);
        if (isset($filters['agence_id']) && ! in_array((int) $filters['agence_id'], $allowed, true)) {
            throw new AccessDeniedHttpException('Agency is outside the authorized scope.');
        }

        $filters['agence_ids'] = $allowed;
    }

    private function assertNoExecutableMarkup(mixed $value): void
    {
        if (is_string($value) && preg_match('/<\/?(script|iframe|object|embed)\b|javascript:/i', $value)) {
            throw new InvalidArgumentException('Contenu exécutable interdit.');
        }
        if (is_array($value)) {
            foreach ($value as $item) {
                $this->assertNoExecutableMarkup($item);
            }
        }
    }

    private function assertAgencyScope(mixed $agencyId, array $scope): void
    {
        $allowed = $scope['agency_ids'] ?? null;
        if ($agencyId !== null && is_array($allowed) && ! in_array((int) $agencyId, array_map('intval', $allowed), true)) {
            throw new AccessDeniedHttpException('Agence hors périmètre autorisé.');
        }
    }
}
