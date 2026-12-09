<?php

namespace Tests\Unit\Services;

use App\Models\Conversation;
use App\Services\ClarificationService;
use App\Services\UnavailableAiGateway;
use Tests\TestCase;

class ConversationServicesTest extends TestCase
{
    public function test_clarification_is_structured_and_identifiers_are_preserved(): void
    {
        $result = (new ClarificationService)->required('supplier_id', 'Quel fournisseur ?', [
            ['id' => 1, 'label' => 'Atlas Travel — Tunisie'],
            ['id' => 2, 'label' => 'Atlas Travel — Maroc'],
        ]);
        $this->assertTrue($result['required']);
        $this->assertSame(2, $result['options'][1]['id']);
    }

    public function test_ai_gateway_returns_explicit_unavailability(): void
    {
        $result = (new UnavailableAiGateway)->answer(new Conversation, 'Quel est le CA ?');
        $this->assertSame('service_unavailable', $result->status);
        $this->assertNull($result->answer);
    }
}
