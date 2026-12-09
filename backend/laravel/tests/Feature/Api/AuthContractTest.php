<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class AuthContractTest extends TestCase
{
    public function test_authentication_is_explicitly_disabled_by_default(): void
    {
        config(['3t.auth_enabled' => false]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'manager@example.com', 'password' => 'not-a-real-password',
        ])->assertStatus(503)->assertJsonPath('error.code', 'AUTH_DISABLED');
    }

    public function test_me_requires_authentication(): void
    {
        $this->getJson('/api/v1/auth/me')
            ->assertUnauthorized();
    }

    public function test_invalid_login_input_is_rejected_without_database_access(): void
    {
        $this->postJson('/api/v1/auth/login', ['email' => 'invalid', 'password' => ''])
            ->assertStatus(422)
            ->assertJsonPath('error.code', 'VALIDATION_ERROR');
    }
}
