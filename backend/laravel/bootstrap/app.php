<?php

use App\Exceptions\BusinessException;
use App\Http\Middleware\AuthenticateInternalService;
use App\Http\Middleware\EnsureActiveUser;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\PayloadLimit;
use App\Http\Middleware\RequestId;
use App\Http\Middleware\RequestLogging;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            Route::middleware('api')->prefix('internal/v1')->group(base_path('routes/internal.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(RequestId::class);
        $middleware->append(RequestLogging::class);
        $middleware->append(PayloadLimit::class);
        $middleware->statefulApi();
        // La connexion initialise précisément la session et le cookie CSRF.
        // Elle ne doit donc pas être bloquée par un ancien token navigateur.
        // Les autres routes mutantes restent protégées par Sanctum/CSRF.
        $middleware->validateCsrfTokens(except: [
            'api/v1/auth/login',
        ]);
        $middleware->redirectGuestsTo(fn (Request $request): ?string => $request->is('api/*') ? null : '/');
        $middleware->alias(['role' => EnsureRole::class, 'active' => EnsureActiveUser::class, 'internal.service' => AuthenticateInternalService::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
        $exceptions->render(function (ValidationException $exception, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            return response()->json([
                'status' => 'error', 'data' => null, 'metadata' => [], 'pagination' => null, 'warnings' => [],
                'error' => ['code' => 'VALIDATION_ERROR', 'message' => 'Les paramètres sont invalides.', 'details' => $exception->errors()],
                'request_id' => (string) $request->attributes->get('request_id'),
            ], 422);
        });
        $exceptions->render(function (BusinessException $exception, Request $request) {
            if (! $request->is('api/*') && ! $request->is('internal/*')) {
                return null;
            }

            return response()->json([
                'status' => 'error', 'data' => null, 'metadata' => [], 'pagination' => null, 'warnings' => [],
                'error' => ['code' => $exception->errorCode, 'message' => $exception->getMessage(), 'details' => $exception->details],
                'request_id' => (string) $request->attributes->get('request_id'),
            ], $exception->httpStatus);
        });
        $exceptions->render(function (QueryException $exception, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            return response()->json([
                'status' => 'error', 'data' => null, 'metadata' => [], 'pagination' => null, 'warnings' => [],
                'error' => ['code' => 'APPLICATION_DATABASE_UNAVAILABLE', 'message' => 'La base technique est indisponible.', 'details' => []],
                'request_id' => (string) $request->attributes->get('request_id'),
            ], 503);
        });
    })->create();
