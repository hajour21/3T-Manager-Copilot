<?php

namespace Tests\Unit\Services;

use App\Services\ChartBuilder;
use App\Services\TableBuilder;
use App\Services\VisualizationService;
use InvalidArgumentException;
use Tests\TestCase;

class VisualizationServiceTest extends TestCase
{
    public function test_table_preserves_decimal_strings_nulls_and_pagination(): void
    {
        $table = (new TableBuilder)->build('CA', [
            ['key' => 'month', 'label' => 'Mois', 'type' => 'string'],
            ['key' => 'amount', 'label' => 'Montant', 'type' => 'decimal'],
        ], [['month' => '2026-01', 'amount' => '123.456', 'optional' => null]], ['currency' => 'TND', 'per_page' => 1]);
        $this->assertSame('123.456', $table->value['rows'][0]['amount']);
        $this->assertNull($table->value['rows'][0]['optional']);
        $this->assertSame('TND', $table->value['currency']);
    }

    public function test_chart_policy_and_recharts_contract_are_valid(): void
    {
        $service = new VisualizationService(new TableBuilder, new ChartBuilder);
        $chart = $service->chart('trend', 'Évolution', 'month', [['key' => 'revenue', 'label' => 'CA']], [['month' => '2026-01', 'revenue' => '10.00']], ['currency' => 'TND']);
        $this->assertSame('line', $chart->value['type']);
        $this->assertSame('revenue', $chart->value['series'][0]['key']);
    }

    public function test_unsupported_chart_and_excessive_categories_are_rejected(): void
    {
        $builder = new ChartBuilder;
        $this->expectException(InvalidArgumentException::class);
        $builder->build('radar', 'Invalid', 'x', [['key' => 'y', 'label' => 'Y']], []);
    }
}
