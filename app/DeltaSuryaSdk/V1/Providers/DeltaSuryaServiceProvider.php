<?php

namespace App\DeltaSuryaSdk\V1\Providers;

use App\DeltaSuryaSdk\V1\DeltaSuryaSdk;
use App\DeltaSuryaSdk\V1\Lib\HttpClient;
use Illuminate\Support\ServiceProvider;

class DeltaSuryaServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(HttpClient::class, function () {
            return new HttpClient();
        });

        $this->app->singleton(DeltaSuryaSdk::class, function () {
            return new DeltaSuryaSdk();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
