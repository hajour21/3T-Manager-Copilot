<?php

namespace App\Providers;

use App\Contracts\AiGatewayContract;
use App\Contracts\Clock;
use App\Contracts\ExchangeRateReader;
use App\Enums\UserRole;
use App\Repositories\AgencyRepository;
use App\Repositories\BookingRepository;
use App\Repositories\ClientRepository;
use App\Repositories\ExchangeRateRepository;
use App\Repositories\HotelRepository;
use App\Repositories\SupplierRepository;
use App\Services\FastApiGateway;
use App\Services\UnavailableAiGateway;
use App\Support\SystemClock;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(Clock::class, SystemClock::class);
        $this->app->bind(AiGatewayContract::class, filled(config('3t.ai.url')) && filled(config('3t.ai.token')) ? FastApiGateway::class : UnavailableAiGateway::class);
        $this->app->bind(ExchangeRateReader::class, ExchangeRateRepository::class);
        foreach ([
            AgencyRepository::class,
            BookingRepository::class,
            ClientRepository::class,
            ExchangeRateRepository::class,
            HotelRepository::class,
            SupplierRepository::class,
        ] as $repository) {
            $this->app->bind($repository);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('chat', fn ($request) => Limit::perMinute(20)->by($request->user()?->id ?: $request->ip()));
        RateLimiter::for('internal', fn ($request) => Limit::perMinute(60)->by($request->ip()));
        Gate::define('admin', fn ($user): bool => $user->role === UserRole::ADMIN->value);
        Gate::define('manage-agency', fn ($user, int $agencyId): bool => $user->hasAgencyAccess($agencyId));
    }
}
