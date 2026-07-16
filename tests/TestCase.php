<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Foundation\Application;
use Inertia\ServiceProvider as InertiaServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Pagerlite\Laravel\PagerLite;
use Pagerlite\Laravel\PagerLiteServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        PagerLite::auth(null);

        Factory::guessFactoryNamesUsing(function (string $modelName): string {
            return sprintf('Pagerlite\\Laravel\\Database\\Factories\\%sFactory', class_basename($modelName));
        });
    }

    /**
     * @param  Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            InertiaServiceProvider::class,
            PagerLiteServiceProvider::class,
        ];
    }

    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('inertia.testing.page_paths', [__DIR__.'/../resources/js/Pages']);
    }
}
