<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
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
        RateLimiter::for('role-login', function (Request $request) {
            $identifier = $request->input('username') ?? 'guest';

            return Limit::perMinute(5)->by(
                Str::lower((string) $identifier).'|'.$request->ip()
            );
        });

        RateLimiter::for('public-registration', function (Request $request) {
            return Limit::perHour(10)->by($request->ip());
        });
    }
}
