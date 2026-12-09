<?php

namespace App\Http\Controllers\Internal;

use App\Http\Requests\Internal\ToolExecutionRequest;
use App\Services\ToolRegistryService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

final class ToolController
{
    public function __construct(private readonly ToolRegistryService $registry) {}

    public function index(): JsonResponse
    {
        return response()->json(['status' => 'success', 'data' => $this->registry->definitions()]);
    }

    public function execute(string $tool, ToolExecutionRequest $request): JsonResponse
    {
        try {
            $data = $this->registry->execute($tool, $request->input('parameters'), (array) $request->attributes->get('authorized_scope'));
        } catch (InvalidArgumentException $exception) {
            return response()->json(['status' => 'error', 'error' => ['code' => 'INVALID_TOOL_REQUEST', 'message' => $exception->getMessage()]], 422);
        }

        return response()->json(['status' => 'success', 'data' => $data, 'request_id' => $request->attributes->get('request_id')]);
    }
}
