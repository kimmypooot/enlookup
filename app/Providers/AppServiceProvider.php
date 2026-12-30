<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // The lookup answers who is who, so it is slowed down per address (legacy: 10 a minute).
        RateLimiter::for('lookup', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
        RateLimiter::for('visits', fn (Request $request) => Limit::perMinute(30)->by($request->ip()));
    }
}
