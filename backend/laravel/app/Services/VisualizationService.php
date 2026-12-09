<?php

namespace App\Services;

use App\DTOs\VisualizationChart;
use App\DTOs\VisualizationTable;

final class VisualizationService
{
    public function __construct(private readonly TableBuilder $tables, private readonly ChartBuilder $charts) {}

    public function table(string $title, array $columns, array $rows, array $options = []): VisualizationTable
    {
        return $this->tables->build($title, $columns, $rows, $options);
    }

    public function chart(string $purpose, string $title, string $xKey, array $series, array $data, array $options = []): VisualizationChart
    {
        $type = $options['type'] ?? $this->charts->choose($purpose);

        return $this->charts->build($type, $title, $xKey, $series, $data, $options);
    }
}
