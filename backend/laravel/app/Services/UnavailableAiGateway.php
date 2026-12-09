<?php

namespace App\Services;

use App\Contracts\AiGatewayContract;
use App\DTOs\ChatGatewayResponse;
use App\Models\Conversation;

final class UnavailableAiGateway implements AiGatewayContract
{
    public function answer(Conversation $conversation, string $question, array $context = []): ChatGatewayResponse
    {
        return new ChatGatewayResponse('service_unavailable', warnings: ['Le service IA n’est pas configuré.']);
    }
}
