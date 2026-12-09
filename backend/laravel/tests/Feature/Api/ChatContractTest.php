<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class ChatContractTest extends TestCase
{
    public function test_chat_requires_authentication_before_validating_question_length(): void
    {
        $this->postJson('/api/v1/chat', ['question' => ''])
            ->assertUnauthorized();
    }

    public function test_chat_requires_authentication_before_processing_authorization_context(): void
    {
        $this->postJson('/api/v1/chat', [
            'question' => 'Analyse les ventes',
            'agency_id' => 999,
            'authorization_context' => ['role' => 'ADMIN'],
        ])->assertUnauthorized();
    }
}
