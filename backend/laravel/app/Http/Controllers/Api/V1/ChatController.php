<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\ChatRequest;
use App\Services\ChatService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

final class ChatController
{
    public function __construct(private readonly ChatService $chat) {}

    public function __invoke(ChatRequest $request): JsonResponse
    {
        return ApiResponse::success($this->chat->ask(
            $request->string('question')->toString(),
            $request->input('conversation_id'),
            $request->only(['preferred_currency', 'visualization', 'include_trace', 'clarification_response']),
            $request->user(),
        ), (string) $request->attributes->get('request_id'));
    }
}
