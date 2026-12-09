<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_health_endpoint_returns_homogeneous_json(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response->assertOk()
            ->assertHeader('X-Request-Id')
            ->assertJsonStructure(['data' => ['name', 'version', 'status'], 'meta' => ['request_id']])
            ->assertJsonPath('data.status', 'ok');
    }

    public function test_request_id_is_propagated(): void
    {
        $response = $this->withHeader('X-Request-Id', 'audit-request-001')
            ->getJson('/api/v1/health');

        $response->assertHeader('X-Request-Id', 'audit-request-001')
            ->assertJsonPath('meta.request_id', 'audit-request-001');
    }

    public function test_capabilities_report_available_backend_features(): void
    {
        $this->getJson('/api/v1/capabilities')
            ->assertOk()
            ->assertJsonPath('data.business_data_access', 'read_only')
            ->assertJsonPath('data.features.business_queries', true)
            ->assertJsonPath('data.features.dashboard_analytics', true)
            ->assertJsonPath('data.features.conversations', true);
    }

    public function test_unknown_api_route_returns_json_error(): void
    {
        $this->getJson('/api/v1/does-not-exist')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }
}
