<?php

namespace App\Providers;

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
        if ($this->app->isProduction()) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // First boot on a new server: create the SQLite file the migrations fill.
        $sqlite = config('database.connections.sqlite.database');
        if (config('database.default') === 'sqlite' && $sqlite !== ':memory:' && ! file_exists($sqlite)) {
            @mkdir(dirname($sqlite), 0775, true);
            @touch($sqlite);
        }
        //
    }
}
