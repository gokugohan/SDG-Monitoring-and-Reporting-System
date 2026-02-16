<?php

namespace App\Providers;

use App\Models\DataPoint;
use App\Observers\DataPointObserver;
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
        if (env('APP_ENV') === 'production') {
            URL::forceScheme('https');
        }

        DataPoint::observe(DataPointObserver::class);
    }
}
