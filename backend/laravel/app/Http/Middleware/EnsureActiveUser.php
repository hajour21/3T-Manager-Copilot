<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user === null) {
            return response()->json(['status' => 'error', 'data' => null, 'error' => ['code' => 'UNAUTHENTICATED', 'message' => 'Authentification requise.'], 'request_id' => (string) $request->attributes->get('request_id')], 401);
        }
        if (! $user->is_active) {
            auth()->logout();
            $request->session()->invalidate();

            return response()->json(['status' => 'error', 'data' => null, 'error' => ['code' => 'ACCOUNT_DISABLED', 'message' => 'Ce compte est désactivé.'], 'request_id' => (string) $request->attributes->get('request_id')], 403);
        }

        return $next($request);
    }
}
