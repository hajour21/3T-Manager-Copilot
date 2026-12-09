<?php

namespace App\Contracts;

use App\DTOs\ChatGatewayResponse;
use App\Models\Conversation;

interface AiGatewayContract
{
    public function answer(Conversation $conversation, string $question, array $context = []): ChatGatewayResponse;
}
