<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class DatabaseHealthTest extends TestCase
{
    public function test_database_health_does_not_expose_credentials(): void
    {
        $response = $this->getJson('/api/v1/health/database');

        $this->assertContains($response->status(), [200, 503]);
        $payload = json_encode($response->json(), JSON_THROW_ON_ERROR);
        $this->assertStringNotContainsString('password', strtolower($payload));
        $this->assertStringNotContainsString('BUSINESS_DB_', $payload);
    }
}
