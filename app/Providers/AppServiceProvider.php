<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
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
        $host = request()->server('HTTP_HOST') ?? '';
        $isLocalHost = str_starts_with($host, 'localhost')
            || str_starts_with($host, '127.0.0.1')
            || str_starts_with($host, '[::1]')
            || str_ends_with(explode(':', $host)[0], '.test');

        $isHttpsProxy = (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
            || str_contains($host, 'onrender.com');

        if ($isHttpsProxy || ((config('app.env') === 'production' || app()->environment('production')) && !$isLocalHost)) {
            URL::forceScheme('https');
        }
    }
}

