<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class AuthenticateInternalService
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = (string) config('3t.ai.token');
        $provided = (string) $request->bearerToken();
        if ($token === '' || $provided === '' || ! hash_equals($token, $provided)) {
            return response()->json(['status' => 'error', 'error' => ['code' => 'INTERNAL_UNAUTHORIZED', 'message' => 'Communication interne non autorisée.']], 401);
        }

        $scope = $this->scope($request, $token);
        if ($scope === null && $request->routeIs('internal.tools.execute')) {
            return response()->json(['status' => 'error', 'error' => ['code' => 'INVALID_SCOPE', 'message' => 'Contexte signé absent ou invalide.']], 403);
        }
        $request->attributes->set('authorized_scope', $scope ?? []);

        return $next($request);
    }

    private function scope(Request $request, string $token): ?array
    {
        $encoded = (string) $request->header('X-3T-Scope');
        $signature = (string) $request->header('X-3T-Scope-Signature');
        if ($encoded === '' || $signature === '') {
            return null;
        }
        $expected = hash_hmac('sha256', $encoded, $token);
        if (! hash_equals($expected, $signature)) {
            return null;
        }
        $decoded = base64_decode($encoded, true);
        $scope = is_string($decoded) ? json_decode($decoded, true) : null;

        return is_array($scope) ? $scope : null;
    }
}
