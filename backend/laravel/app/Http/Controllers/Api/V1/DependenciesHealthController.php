<?php

namespace App\Http\Controllers\Api\V1;

use App\Services\HealthService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class DependenciesHealthController
{
    public function __invoke(Request $request, HealthService $health): JsonResponse
    {
        $statuses = $health->dependencies();
        $hasUnavailable = in_array('unavailable', $statuses, true);

        return ApiResponse::success($statuses, (string) $request->attributes->get('request_id'), $hasUnavailable ? 503 : 200);
    }
}
