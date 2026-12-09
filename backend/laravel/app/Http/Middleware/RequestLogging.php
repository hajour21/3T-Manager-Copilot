<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

final class RequestLogging
{
    public function handle(Request $request, Closure $next): mixed
    {
        $started = microtime(true);
        try {
            $response = $next($request);
            Log::info('http.request', [
                'request_id' => $request->attributes->get('request_id'), 'endpoint' => $request->route()?->uri(),
                'method' => $request->method(), 'status' => $response->getStatusCode(),
                'duration_ms' => (int) round((microtime(true) - $started) * 1000),
            ]);

            return $response;
        } catch (Throwable $exception) {
            Log::warning('http.exception', [
                'request_id' => $request->attributes->get('request_id'), 'endpoint' => $request->route()?->uri(),
                'method' => $request->method(), 'error_type' => $exception::class,
                'duration_ms' => (int) round((microtime(true) - $started) * 1000),
            ]);
            throw $exception;
        }
    }
}
