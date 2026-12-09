<?php

namespace App\Http\Controllers\Api\V1;

use App\Services\Business\BusinessDatabaseInspector;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class DatabaseHealthController
{
    public function __invoke(Request $request, BusinessDatabaseInspector $inspector): JsonResponse
    {
        $status = $inspector->connectionStatus();
        $payload = [
            'status' => $status['ok'] ? 'ok' : 'unavailable',
            'business_connection' => $status['ok'],
        ];

        if (app()->environment(['local', 'testing'])) {
            $payload['database'] = $status['database'];
            $payload['server_version'] = $status['server_version'];
            $payload['error_type'] = $status['error'];
        }

        return ApiResponse::success($payload, (string) $request->attributes->get('request_id'), $status['ok'] ? 200 : 503);
    }
}
