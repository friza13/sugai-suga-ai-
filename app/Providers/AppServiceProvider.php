<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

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
        $this->configureRateLimiting();
        // Force HTTPS di production
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }

    /**
     * Configure the rate limiters for the application.
     */
    protected function configureRateLimiting(): void
    {
        // Rate limiting untuk AI chat requests
        RateLimiter::for('ai_chat', function (Request $request) {
            return Limit::perMinute(30)
                ->by($request->user()?->id ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'error' => 'Terlalu banyak permintaan chat. Silakan tunggu sebentar.'
                    ], 429, $headers);
                });
        });

        // Rate limiting untuk file upload
        RateLimiter::for('file_upload', function (Request $request) {
            return Limit::perMinute(10)
                ->by($request->user()?->id ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'error' => 'Terlalu banyak upload file. Silakan tunggu sebentar.'
                    ], 429, $headers);
                });
        });

        // Rate limiting untuk authentication attempts
        RateLimiter::for('auth_attempts', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'error' => 'Terlalu banyak percobaan login. Silakan tunggu 1 menit.'
                    ], 429, $headers);
                });
        });

        // Rate limiting untuk API general (fallback)
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)
                ->by($request->user()?->id ?: $request->ip());
        });
    }
}
