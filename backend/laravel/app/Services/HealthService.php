<?php

namespace App\Services;

use App\Services\Business\BusinessDatabaseInspector;
use Illuminate\Support\Facades\DB;

final class HealthService
{
    public function __construct(private readonly BusinessDatabaseInspector $business) {}

    public function dependencies(): array
    {
        $business = $this->business->connectionStatus();
        $ai = filled(config('3t.ai.url')) && filled(config('3t.ai.token')) ? 'degraded' : 'not_configured';
        $powerbi = app(PowerBIService::class)->status()['status'];

        return [
            'application_database' => $this->application() ? 'healthy' : 'unavailable',
            'business_database' => $business['ok'] ? 'healthy' : 'unavailable',
            'ai_service' => $ai,
            'powerbi' => $powerbi === 'configured' ? 'degraded' : 'not_configured',
        ];
    }

    private function application(): bool
    {
        try {
            DB::connection('application')->getPdo();

            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
