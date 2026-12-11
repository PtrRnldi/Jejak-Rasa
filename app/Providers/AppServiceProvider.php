<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $host = (string) request()->getHost();

        if (
            app()->environment('production')
            || request()->isSecure()
            || str_contains($host, 'ngrok')
            || str_contains($host, 'up.railway.app')
        ) {
            URL::forceScheme('https');
        }
    }
}
