<?php

namespace App\Http\Controllers\Api\V1;

use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class HealthController
{
    public function __invoke(Request $request): JsonResponse
    {
        return ApiResponse::success([
            'name' => (string) config('app.name'),
            'version' => (string) config('app.version', '0.1.0'),
            'status' => 'ok',
            'business_database' => config('database.connections.business.database'),
            'business_database_configured' => filled(config('database.connections.business.password')),
        ], (string) $request->attributes->get('request_id'));
    }
}
