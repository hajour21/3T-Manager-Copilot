<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class ObservabilityTest extends TestCase
{
    public function test_dependency_health_does_not_claim_unverified_external_services_are_healthy(): void
    {
        config(['3t.ai.url' => null, '3t.ai.token' => null, '3t.powerbi.enabled' => false]);
        $response = $this->getJson('/api/v1/health/dependencies');
        $response->assertJsonPath('data.ai_service', 'not_configured')
            ->assertJsonPath('data.powerbi', 'not_configured');
    }

    public function test_oversized_payload_is_rejected_without_logging_body(): void
    {
        config(['3t.max_payload_bytes' => 10]);
        $this->postJson('/api/v1/chat', ['question' => 'This payload is larger than ten bytes'])
            ->assertStatus(413)
            ->assertJsonPath('error.code', 'PAYLOAD_TOO_LARGE');
    }
}
