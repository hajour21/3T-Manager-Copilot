<?php

namespace App\Services;

use App\Contracts\AiGatewayContract;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class ChatService
{
    public function __construct(
        private readonly ConversationService $conversations,
        private readonly MessageService $messages,
        private readonly ConversationContextService $context,
        private readonly AiGatewayContract $gateway,
    ) {}

    public function ask(string $question, ?string $conversationId = null, array $options = [], ?User $user = null): array
    {
        $started = microtime(true);
        $conversation = $conversationId === null ? $this->conversations->create(user: $user) : $this->conversations->findOwned($conversationId, $user);
        $this->messages->add($conversation, 'user', $question, 'completed', ['options' => $options]);
        $response = $this->gateway->answer($conversation, $question, [
            'recent' => $this->context->recent($conversation),
            'preferred_currency' => $options['preferred_currency'] ?? null,
            'visualization' => $options['visualization'] ?? 'auto',
            'clarification' => $options['clarification_response'] ?? null,
            'authorized_scope' => $this->authorizedScope(),
        ]);
        $assistant = $this->messages->add($conversation, 'assistant', $response->answer ?? '', $response->status, [
            'data' => $response->data, 'warnings' => $response->warnings, 'trace' => $response->trace,
        ]);

        return [
            'conversation_id' => $conversation->id, 'message_id' => $assistant->id, 'status' => $response->status,
            'answer' => $response->answer, 'data' => $response->data, 'period' => null, 'scope' => null,
            'currency' => $options['preferred_currency'] ?? null, 'table' => null, 'chart' => null,
            'clarification' => $response->clarification, 'trace' => $options['include_trace'] ?? false ? $response->trace : null,
            'warnings' => $response->warnings, 'execution_time_ms' => (int) round((microtime(true) - $started) * 1000),
        ];
    }

    private function authorizedScope(): array
    {
        $user = request()->user() ?? auth()->user();
        if ($user === null) {
            return ['mode' => 'session'];
        }

        $scope = ['mode' => 'user', 'role' => $user->role];
        if ($user->role !== 'ADMIN') {
            $scope['agency_ids'] = array_values(array_unique(array_merge(
                $user->agency_id === null ? [] : [(int) $user->agency_id],
                DB::connection('application')->table('user_agencies')->where('user_id', $user->id)->pluck('agency_id')->map(fn ($id): int => (int) $id)->all(),
            )));
        }

        return $scope;
    }
}
