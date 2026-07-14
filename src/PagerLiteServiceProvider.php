<?php

declare(strict_types=1);

namespace Pagerlite\Laravel;

use Illuminate\Support\ServiceProvider;

final class PagerLiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/pagerlite.php', 'pagerlite');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'pagerlite');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/pagerlite.php' => config_path('pagerlite.php'),
            ], 'pagerlite-config');
        }
    }
}
