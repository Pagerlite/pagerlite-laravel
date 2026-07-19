<?php

declare(strict_types=1);

namespace Pagerlite\Laravel;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Pagerlite\Laravel\Console\InstallCommand;
use Pagerlite\Laravel\Http\Middleware\Authorize;
use Pagerlite\Laravel\Http\Middleware\HandleInertiaRequests;

final class PagerLiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/pagerlite.php', 'pagerlite');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'pagerlite');
        $this->registerRoutes();

        if ($this->app->runningInConsole()) {
            $this->commands([InstallCommand::class]);

            $this->publishes([
                __DIR__.'/../config/pagerlite.php' => config_path('pagerlite.php'),
            ], 'pagerlite-config');

            $this->publishes([
                __DIR__.'/../dist' => public_path('vendor/pagerlite'),
            ], 'pagerlite-assets');
        }
    }

    private function registerRoutes(): void
    {
        Route::group(['prefix' => config('pagerlite.path'), 'as' => 'pagerlite.'], function (): void {
            Route::group(['middleware' => ['web', Authorize::class, HandleInertiaRequests::class]], function (): void {
                $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
            });
            Route::group(['middleware' => ['web', HandleInertiaRequests::class]], function (): void {
                $this->loadRoutesFrom(__DIR__.'/../routes/embed.php');
            });
            $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        });
    }
}
