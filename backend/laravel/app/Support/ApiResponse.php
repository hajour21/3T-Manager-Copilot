<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

final class ApiResponse
{
    /** @param array<string, mixed> $data */
    public static function success(array $data, string $requestId, int $status = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $data,
            'metadata' => [],
            'pagination' => null,
            'warnings' => [],
            'error' => null,
            'request_id' => $requestId,
            'meta' => ['request_id' => $requestId],
        ], $status);
    }

    public static function error(string $code, string $message, string $requestId, int $status = 400, array $details = []): JsonResponse
    {
        return response()->json([
            'status' => 'error', 'data' => null, 'metadata' => [], 'pagination' => null, 'warnings' => [],
            'error' => ['code' => $code, 'message' => $message, 'details' => $details],
            'request_id' => $requestId, 'meta' => ['request_id' => $requestId],
        ], $status);
    }
}
