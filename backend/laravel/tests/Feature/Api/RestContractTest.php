<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class RestContractTest extends TestCase
{
    public function test_powerbi_status_requires_authentication(): void
    {
        $response = $this->getJson('/api/v1/bi/status');

        $response->assertUnauthorized();
    }

    public function test_exchange_conversion_requires_authentication(): void
    {
        $response = $this->getJson('/api/v1/exchange-rates/convert?date=not-a-date&amount=-1&source_currency=GBP&target_currency=TND');

        $response->assertUnauthorized();
    }

    public function test_no_arbitrary_sql_route_is_registered(): void
    {
        $this->assertFalse(collect(app('router')->getRoutes()->getRoutes())->contains(
            fn ($route) => str_contains($route->uri(), 'sql'),
        ));
    }
}
