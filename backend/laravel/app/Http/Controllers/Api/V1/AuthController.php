<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\LoginRequest;
use App\Http\Requests\Api\V1\UpdatePasswordRequest;
use App\Http\Requests\Api\V1\UpdateProfileRequest;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

final class AuthController
{
    public function login(LoginRequest $request): JsonResponse
    {
        if (! config('3t.auth_enabled')) {
            return ApiResponse::error('AUTH_DISABLED', 'L’authentification est désactivée dans cet environnement.', $this->requestId($request), 503);
        }

        $key = Str::transliterate(Str::lower($request->string('email')->toString())).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return ApiResponse::error('TOO_MANY_ATTEMPTS', 'Trop de tentatives. Réessayez plus tard.', $this->requestId($request), 429);
        }

        if (! Auth::attempt(['email' => $request->string('email')->toString(), 'password' => $request->string('password')->toString(), 'is_active' => true], true)) {
            RateLimiter::hit($key, 60);

            return ApiResponse::error('INVALID_CREDENTIALS', 'Identifiants invalides.', $this->requestId($request), 401);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return ApiResponse::success(['user' => $this->safeUser($request->user())], $this->requestId($request));
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return ApiResponse::success(['logged_out' => true], $this->requestId($request));
    }

    public function me(Request $request): JsonResponse
    {
        return ApiResponse::success(['user' => $this->safeUser($request->user())], $this->requestId($request));
    }

    public function profile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->forceFill($request->validated())->save();

        return ApiResponse::success(['user' => $this->safeUser($user->refresh())], $this->requestId($request));
    }

    public function password(UpdatePasswordRequest $request): JsonResponse
    {
        $request->user()->update(['password' => $request->string('password')->toString()]);
        $request->session()->regenerate();

        return ApiResponse::success(['updated' => true], $this->requestId($request));
    }

    private function safeUser(?object $user): array
    {
        return ['id' => $user?->id, 'name' => $user?->name, 'email' => $user?->email, 'role' => $user?->role, 'agency_id' => $user?->agency_id, 'is_active' => (bool) ($user?->is_active ?? false)];
    }

    private function requestId(Request $request): string
    {
        return (string) $request->attributes->get('request_id');
    }
}
