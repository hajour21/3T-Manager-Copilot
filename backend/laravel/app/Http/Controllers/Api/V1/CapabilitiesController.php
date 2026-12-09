<?php

namespace App\Http\Controllers\Api\V1;

use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class CapabilitiesController
{
    public function __invoke(Request $request): JsonResponse
    {
        return ApiResponse::success([
            'api_version' => config('3t.api_version'),
            'auth_enabled' => (bool) config('3t.auth_enabled'),
            'business_data_access' => 'read_only',
            'ai_service_configured' => filled(config('3t.ai.url')),
            'powerbi_enabled' => (bool) config('3t.powerbi.enabled'),
            'features' => [
                'health' => true,
                'capabilities' => true,
                'business_queries' => true,
                'dashboard_analytics' => true,
                'conversations' => true,
            ],
        ], (string) $request->attributes->get('request_id'));
    }
}
