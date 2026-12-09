<?php

namespace App\Services;

use App\Models\Conversation;

final class ConversationContextService
{
    public function recent(Conversation $conversation, int $limit = 20): array
    {
        return $conversation->messages()->latest('created_at')->limit($limit)->get()->reverse()->map(fn ($message): array => [
            'role' => $message->role, 'content' => $message->content, 'status' => $message->status,
        ])->values()->all();
    }
}
