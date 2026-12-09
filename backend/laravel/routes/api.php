<?php

use App\Http\Controllers\Api\V1\AdminUserController;
use App\Http\Controllers\Api\V1\AnalyticsController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CapabilitiesController;
use App\Http\Controllers\Api\V1\ChatController;
use App\Http\Controllers\Api\V1\ConversationController;
use App\Http\Controllers\Api\V1\DatabaseHealthController;
use App\Http\Controllers\Api\V1\DependenciesHealthController;
use App\Http\Controllers\Api\V1\ExchangeRateController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\PowerBIController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', HealthController::class);
    Route::get('/health/database', DatabaseHealthController::class);
    Route::get('/health/dependencies', DependenciesHealthController::class);
    Route::get('/capabilities', CapabilitiesController::class);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::middleware(['auth:sanctum', 'active'])->group(function (): void {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::get('/analytics/dashboard', [AnalyticsController::class, 'dashboard']);
        Route::put('/auth/profile', [AuthController::class, 'profile']);
        Route::put('/auth/password', [AuthController::class, 'password']);
        Route::post('/conversations', [ConversationController::class, 'store']);
        Route::get('/conversations', [ConversationController::class, 'index']);
        Route::get('/conversations/{id}/messages', [ConversationController::class, 'messages']);
        Route::get('/conversations/{id}', [ConversationController::class, 'show']);
        Route::patch('/conversations/{id}', [ConversationController::class, 'update']);
        Route::delete('/conversations/{id}', [ConversationController::class, 'destroy']);
        Route::post('/chat', ChatController::class)->middleware('throttle:chat');
        Route::get('/exchange-rates/convert', [ExchangeRateController::class, 'convert']);
        Route::get('/bi/status', [PowerBIController::class, 'status']);
        Route::get('/bi/reports', [PowerBIController::class, 'reports']);
        Route::get('/bi/embed-config', [PowerBIController::class, 'embedConfig']);
        Route::middleware('role:ADMIN')->prefix('admin')->group(function (): void {
            Route::get('/agencies', [AdminUserController::class, 'agencies']);
            Route::get('/users', [AdminUserController::class, 'index']);
            Route::post('/users', [AdminUserController::class, 'store']);
            Route::patch('/users/{id}', [AdminUserController::class, 'update']);
            Route::patch('/users/{id}/status', [AdminUserController::class, 'status']);
        });
    });
});
