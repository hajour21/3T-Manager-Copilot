<?php

namespace App\Services;

use App\Services\Business\BusinessDatabaseInspector;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

final class HealthService
{
    public function __construct(private readonly BusinessDatabaseInspector $business) {}

    public function dependencies(): array
    {
        $business = $this->business->connectionStatus();
        $ai = $this->ai();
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

    private function ai(): string
    {
        $url = trim((string) config('3t.ai.url'));
        $token = trim((string) config('3t.ai.token'));

        if ($url === '' || $token === '') {
            return 'not_configured';
        }

        try {
            $response = Http::acceptJson()
                ->withToken($token)
                ->connectTimeout(1)
                ->timeout(2)
                ->get(rtrim($url, '/') . '/health');

            if (! $response->successful()) {
                return 'unavailable';
            }

            $payload = $response->json();

            return is_array($payload) && ($payload['status'] ?? null) === 'ok'
                ? 'healthy'
                : 'degraded';
        } catch (ConnectionException) {
            return 'unavailable';
        } catch (\Throwable) {
            return 'degraded';
        }
    }
}
