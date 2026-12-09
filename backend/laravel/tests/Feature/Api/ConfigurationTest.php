<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class ConfigurationTest extends TestCase
{
    public function test_application_and_business_connections_are_defined(): void
    {
        $this->assertSame('pgsql', config('database.connections.application.driver'));
        $this->assertSame('pgsql', config('database.connections.business.driver'));
        $this->assertSame('3t_manager_copilot', config('database.connections.business.database'));
    }

    public function test_capabilities_do_not_expose_secret_values(): void
    {
        $response = $this->getJson('/api/v1/capabilities');
        $payload = json_encode($response->json(), JSON_THROW_ON_ERROR);

        $this->assertStringNotContainsString('BUSINESS_DB_PASSWORD', $payload);
        $this->assertStringNotContainsString('AI_SERVICE_TOKEN', $payload);
        $this->assertStringNotContainsString('POWERBI_CLIENT_SECRET', $payload);
    }
}
