<?php

namespace App\Services;

use App\Contracts\AiGatewayContract;
use App\DTOs\ChatGatewayResponse;
use App\Models\Conversation;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

final class FastApiGateway implements AiGatewayContract
{
    public function answer(Conversation $conversation, string $question, array $context = []): ChatGatewayResponse
    {
        $url = trim((string) config('3t.ai.url'));
        $token = trim((string) config('3t.ai.token'));
        if ($url === '' || $token === '') {
            return new ChatGatewayResponse('service_unavailable', warnings: ['Le service IA n’est pas configuré.']);
        }

        $requestId = (string) request()->attributes->get('request_id', Str::uuid());
        $payload = [
            'request_id' => $requestId,
            'question' => $question,
            'conversation_id' => $conversation->id,
            // FastAPI limite le contexte à 12 messages. Dépasser cette limite
            // provoquait un HTTP 422 après quelques échanges dans la même conversation.
            'context' => array_slice($context['recent'] ?? [], -12),
            'period' => $context['period'] ?? null,
            'preferred_currency' => $context['preferred_currency'] ?? null,
            'visualization' => $context['visualization'] ?? 'auto',
            // Noms alignés sur le schéma Pydantic ChatRequest de FastAPI.
            'scope' => $context['authorized_scope'] ?? [],
            'clarification_response' => $context['clarification'] ?? null,
        ];

        try {
            $response = $this->client($token, $requestId)->post(rtrim($url, '/').'/internal/v1/chat', $payload);
            if (! $response->successful()) {
                return new ChatGatewayResponse('service_unavailable', warnings: [sprintf('Le service IA a retourné HTTP %d.', $response->status())]);
            }
            $json = $response->json();
            if (! is_array($json) || ! is_string($json['status'] ?? null) || ! in_array($json['status'], [
                'success', 'clarification_required', 'no_data', 'out_of_scope', 'unauthorized', 'error', 'service_unavailable',
            ], true)) {
                return new ChatGatewayResponse('error', warnings: ['Réponse IA invalide.']);
            }

            return new ChatGatewayResponse(
                $json['status'], is_string($json['answer'] ?? null) ? $json['answer'] : null,
                is_array($json['data'] ?? null) ? $json['data'] : [],
                is_array($json['clarification'] ?? null) ? $json['clarification'] : null,
                is_array($json['warnings'] ?? null) ? $json['warnings'] : [],
                is_array($json['trace'] ?? null) ? $json['trace'] : [],
            );
        } catch (ConnectionException) {
            return new ChatGatewayResponse('service_unavailable', warnings: ['Le service IA est indisponible ou a dépassé le délai.']);
        }
    }

    private function client(string $token, string $requestId): PendingRequest
    {
        return Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'X-3T-Internal-Token' => $token,
        ])
            ->acceptJson()
            ->asJson()
            ->withHeaders(['X-Request-Id' => $requestId])
            ->connectTimeout(2)
            ->timeout(max(1, (int) config('3t.ai.timeout')));
    }
}
