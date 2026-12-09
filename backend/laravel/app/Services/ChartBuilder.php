<?php

namespace App\Services;

use App\DTOs\VisualizationChart;
use InvalidArgumentException;

final class ChartBuilder
{
    private const TYPES = ['bar', 'horizontal_bar', 'line', 'area', 'pie', 'donut'];

    public function build(string $type, string $title, string $xKey, array $series, array $data, array $options = []): VisualizationChart
    {
        $this->assertType($type);
        if ($xKey === '' || count($series) < 1 || count($series) > 10) {
            throw new InvalidArgumentException('Série graphique invalide.');
        }
        foreach ($series as $item) {
            if (! is_array($item) || ! isset($item['key'], $item['label']) || ! is_string($item['key']) || ! is_string($item['label'])) {
                throw new InvalidArgumentException('Définition de série invalide.');
            }
        }
        if (count($data) > 100) {
            throw new InvalidArgumentException('Le graphique contient trop de catégories.');
        }

        return new VisualizationChart([
            'type' => $type, 'title' => $title, 'subtitle' => $options['subtitle'] ?? null,
            'x_key' => $xKey, 'series' => array_values($series), 'data' => array_values($data),
            'unit' => $options['unit'] ?? null, 'currency' => $options['currency'] ?? null,
            'period' => $options['period'] ?? null, 'scope' => $options['scope'] ?? null,
            'display_options' => $options['display_options'] ?? [],
            'warnings' => array_values(array_merge($options['warnings'] ?? [], count($data) === 0 ? ['Aucune donnée à afficher.'] : [])),
        ]);
    }

    public function choose(string $purpose): string
    {
        return match ($purpose) {
            'trend' => 'line', 'comparison' => 'bar', 'ranking' => 'horizontal_bar',
            'distribution' => 'donut', 'detail' => throw new InvalidArgumentException('Un tableau est requis pour les détails.'),
            default => throw new InvalidArgumentException('Finalité graphique non autorisée.'),
        };
    }

    private function assertType(string $type): void
    {
        if (! in_array($type, self::TYPES, true)) {
            throw new InvalidArgumentException('Type de graphique non autorisé.');
        }
    }
}
