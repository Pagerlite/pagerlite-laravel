<?php

declare(strict_types=1);

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Pagerlite\Laravel\PagerLiteServiceProvider;

it('merges the package configuration', function (): void {
    expect(config('pagerlite.path'))->toBe('pagerlite')
        ->and(config('pagerlite.escalation.timeout'))->toBe(300)
        ->and(config('pagerlite.rotation.timezone'))->toBe('UTC');
});

it('registers the views namespace', function (): void {
    expect(View::getFinder()->getHints())->toHaveKey('pagerlite');
});

it('publishes the package configuration', function (): void {
    $paths = ServiceProvider::pathsToPublish(PagerLiteServiceProvider::class, 'pagerlite-config');

    expect($paths)->toHaveCount(1)
        ->and(array_values($paths)[0])->toEndWith('pagerlite.php');
});
