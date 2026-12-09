<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;

final class PayloadLimit
{
    public function handle(Request $request, Closure $next): mixed
    {
        $length = (int) $request->header('Content-Length', 0);
        if ($length > (int) config('3t.max_payload_bytes', 1048576)) {
            return ApiResponse::error('PAYLOAD_TOO_LARGE', 'La requête est trop volumineuse.', (string) $request->attributes->get('request_id'), 413);
        }

        return $next($request);
    }
}
