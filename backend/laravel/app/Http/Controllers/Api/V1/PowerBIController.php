<?php

namespace App\Http\Controllers\Api\V1;

use App\Services\PowerBIService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class PowerBIController
{
    public function __construct(private readonly PowerBIService $powerBI) {}

    public function status(Request $request): JsonResponse
    {
        return ApiResponse::success($this->powerBI->status(), $this->requestId($request));
    }

    public function reports(Request $request): JsonResponse
    {
        return ApiResponse::success($this->powerBI->reports(), $this->requestId($request));
    }

    public function embedConfig(Request $request): JsonResponse
    {
        return ApiResponse::success($this->powerBI->embeddedConfiguration(), $this->requestId($request));
    }

    private function requestId(Request $request): string
    {
        return (string) $request->attributes->get('request_id');
    }
}
