<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // ── Rate Limiters ────────────────────────────────────────────
        // Contact form: 5 submissions per minute per IP
        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        // Force HTTPS in production (uncomment when deploying with HTTPS)
        // if (app()->environment('production')) {
        //     URL::forceScheme('https');
        // }
    }
}
