<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Pagerlite\Laravel\Http\Middleware\HandleInertiaRequests;
use Pagerlite\Laravel\PagerLiteServiceProvider;

it('merges the package configuration', function (): void {
    expect(config('pagerlite.path'))->toBe('pagerlite')
        ->and(config('pagerlite.escalation.timeout'))->toBe(300);
});

it('registers the views namespace', function (): void {
    expect(View::getFinder()->getHints())->toHaveKey('pagerlite');
});

it('publishes the package configuration', function (): void {
    $paths = ServiceProvider::pathsToPublish(PagerLiteServiceProvider::class, 'pagerlite-config');

    expect($paths)->toHaveCount(1)
        ->and(array_values($paths)[0])->toEndWith('pagerlite.php');
});

it('publishes the compiled assets', function (): void {
    $paths = ServiceProvider::pathsToPublish(PagerLiteServiceProvider::class, 'pagerlite-assets');

    expect($paths)->toHaveCount(1)
        ->and(array_values($paths)[0])->toEndWith('vendor/pagerlite');
});

it('versions the pages by the published asset build', function (): void {
    $middleware = new HandleInertiaRequests;
    $request = Request::create('/pagerlite');

    $asset = public_path('vendor/pagerlite/app.js');
    $original = File::exists($asset) ? File::get($asset) : null;

    try {
        File::ensureDirectoryExists(dirname($asset));
        File::put($asset, 'compiled');

        expect($middleware->version($request))->toBe(md5('compiled'));

        File::delete($asset);

        expect($middleware->version($request))->toBeNull();
    } finally {
        if ($original !== null) {
            File::put($asset, $original);
        }
    }
});
