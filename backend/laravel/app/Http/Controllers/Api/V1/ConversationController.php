<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\ConversationRequest;
use App\Http\Requests\Api\V1\RenameConversationRequest;
use App\Http\Resources\ConversationResource;
use App\Http\Resources\MessageResource;
use App\Services\ConversationService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ConversationController
{
    public function __construct(private readonly ConversationService $service) {}

    public function store(ConversationRequest $request): JsonResponse
    {
        return ApiResponse::success((new ConversationResource($this->service->create($request->input('title'), $request->user())))->resolve(), $this->id($request), 201);
    }

    public function index(Request $request): JsonResponse
    {
        $paginator = $this->service->list((int) $request->input('per_page', 20), $request->user());

        return ApiResponse::success(['items' => ConversationResource::collection($paginator->items())->resolve()], $this->id($request));
    }

    public function show(string $id, Request $request): JsonResponse
    {
        return ApiResponse::success((new ConversationResource($this->service->findOwned($id, $request->user())))->resolve(), $this->id($request));
    }

    public function update(string $id, RenameConversationRequest $request): JsonResponse
    {
        return ApiResponse::success((new ConversationResource($this->service->rename($id, $request->string('title')->toString(), $request->user())))->resolve(), $this->id($request));
    }

    public function destroy(string $id, Request $request): JsonResponse
    {
        $this->service->delete($id, $request->user());

        return ApiResponse::success(['deleted' => true], $this->id($request));
    }

    public function messages(string $id, Request $request): JsonResponse
    {
        $conversation = $this->service->findOwned($id, $request->user());

        return ApiResponse::success(['items' => MessageResource::collection($conversation->messages()->paginate(50))->resolve()], $this->id($request));
    }

    private function id(Request $request): string
    {
        return (string) $request->attributes->get('request_id');
    }
}
