<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;

final class MessageService
{
    public function add(Conversation $conversation, string $role, string $content, string $status = 'completed', array $metadata = []): Message
    {
        return $conversation->messages()->create(compact('role', 'content', 'status', 'metadata'));
    }
}
