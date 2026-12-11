<?php

namespace Tests\Unit\Services;

use App\Repositories\BookingRepository;
use App\Services\CurrencyService;
use App\Services\AdvancedAnalyticsService;
use App\Services\ToolRegistryService;
use App\Services\VisualizationService;
use InvalidArgumentException;
use Tests\TestCase;

class ToolRegistryServiceTest extends TestCase
{
    public function test_registry_contains_only_named_tools(): void
    {
        $registry = new ToolRegistryService(new BookingRepository, app(CurrencyService::class), app(VisualizationService::class), app(AdvancedAnalyticsService::class));
        $this->assertArrayHasKey('count_bookings', $registry->definitions());
        $this->assertArrayHasKey('convert_currency', $registry->definitions());
    }

    public function test_unknown_tool_is_rejected(): void
    {
        $registry = new ToolRegistryService(new BookingRepository, app(CurrencyService::class), app(VisualizationService::class), app(AdvancedAnalyticsService::class));
        $this->expectException(InvalidArgumentException::class);
        $registry->execute('drop_database', [], []);
    }

    public function test_visualization_tool_rejects_executable_markup(): void
    {
        $registry = new ToolRegistryService(new BookingRepository, app(CurrencyService::class), app(VisualizationService::class), app(AdvancedAnalyticsService::class));
        $this->expectException(InvalidArgumentException::class);
        $registry->execute('generate_visualization', ['kind' => 'table', 'title' => '<script>alert(1)</script>'], []);
    }
}
