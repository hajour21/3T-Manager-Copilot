<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class InternalServiceTest extends TestCase
{
    public function test_internal_tools_require_a_technical_token(): void
    {
        config(['3t.ai.token' => 'real-test-token']);
        $this->getJson('/internal/v1/tools')->assertUnauthorized();
    }

    public function test_internal_tools_do_not_accept_unknown_tools(): void
    {
        config(['3t.ai.token' => 'real-test-token']);
        $this->postJson('/internal/v1/tools/unknown/execute', ['parameters' => []], [
            'Authorization' => 'Bearer real-test-token',
        ])->assertStatus(403);
    }
}
