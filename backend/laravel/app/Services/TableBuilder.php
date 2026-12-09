<?php

namespace App\Services;

use App\DTOs\VisualizationTable;
use InvalidArgumentException;

final class TableBuilder
{
    private const TYPES = ['string', 'integer', 'decimal', 'date', 'percent', 'boolean'];

    public function build(string $title, array $columns, array $rows, array $options = []): VisualizationTable
    {
        $normalized = [];
        foreach ($columns as $column) {
            if (! is_array($column) || ! isset($column['key'], $column['label'], $column['type']) || ! in_array($column['type'], self::TYPES, true)) {
                throw new InvalidArgumentException('Définition de colonne invalide.');
            }
            $normalized[] = ['key' => (string) $column['key'], 'label' => (string) $column['label'], 'type' => $column['type']];
        }

        $page = max(1, (int) ($options['page'] ?? 1));
        $perPage = min(100, max(1, (int) ($options['per_page'] ?? 25)));
        $total = count($rows);
        $rows = array_slice(array_values($rows), ($page - 1) * $perPage, $perPage);
        $sortBy = $options['sort_by'] ?? null;
        if ($sortBy !== null && ! in_array($sortBy, array_column($normalized, 'key'), true)) {
            throw new InvalidArgumentException('Tri de tableau non autorisé.');
        }

        return new VisualizationTable([
            'title' => $title,
            'columns' => $normalized,
            'rows' => $rows,
            'unit' => $options['unit'] ?? null,
            'currency' => $options['currency'] ?? null,
            'pagination' => ['page' => $page, 'per_page' => $perPage, 'total' => $total, 'last_page' => max(1, (int) ceil($total / $perPage))],
            'sort' => ['by' => $sortBy, 'order' => ($options['sort_order'] ?? 'asc') === 'desc' ? 'desc' : 'asc'],
            'totals' => $options['totals'] ?? null,
            'metadata' => $options['metadata'] ?? [],
            'warnings' => $total === 0 ? ['Aucune donnée à afficher.'] : ($options['warnings'] ?? []),
        ]);
    }
}
