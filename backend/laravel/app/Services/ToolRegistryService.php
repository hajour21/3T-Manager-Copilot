<?php

namespace App\Services;

use App\Repositories\BookingRepository;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

final class ToolRegistryService
{
    public function __construct(
        private readonly BookingRepository $bookings,
        private readonly CurrencyService $currency,
        private readonly VisualizationService $visualizations,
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
            'get_cancellation_rate' => ['description' => 'Calculer le taux d’annulation.', 'parameters' => ['filters' => 'object'], 'result' => 'decimal', 'limit' => ['max_rows' => 10000]],
            'get_booking_trends' => ['description' => 'Calculer les tendances de réservation.', 'parameters' => ['grouping' => 'string', 'filters' => 'object'], 'result' => 'array', 'limit' => ['max_rows' => 10000]],
            'resolve_entity' => ['description' => 'Résoudre une entité parmi des candidats vérifiés.', 'parameters' => ['entity' => 'string', 'term' => 'string'], 'result' => 'array', 'limit' => ['max_rows' => 20]],
            'convert_currency' => ['description' => 'Convertir avec les taux de la même date.', 'parameters' => ['date' => 'date', 'amount' => 'decimal', 'source' => 'currency', 'target' => 'currency'], 'result' => 'object', 'limit' => ['max_rows' => 2]],
            'generate_visualization' => ['description' => 'Préparer une visualisation de résultats validés.', 'parameters' => ['type' => 'string', 'data' => 'array'], 'result' => 'object', 'limit' => ['max_rows' => 100]],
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
