<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if ($user === null || ! in_array($user->role, $roles, true)) {
            return response()->json([
                'status' => 'error', 'data' => null, 'metadata' => [], 'pagination' => null, 'warnings' => [],
                'error' => ['code' => 'FORBIDDEN', 'message' => 'Accès interdit.', 'details' => []],
                'request_id' => (string) $request->attributes->get('request_id'),
            ], $user === null ? 401 : 403);
        }

        return $next($request);
    }
}
