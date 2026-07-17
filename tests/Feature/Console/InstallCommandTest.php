<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

it('publishes the configuration and assets and runs the migrations', function (): void {
    $config = config_path('pagerlite.php');
    File::delete($config);

    try {
        $this->artisan('pagerlite:install')
            ->expectsConfirmation('Run the database migrations now?', 'yes')
            ->expectsOutputToContain('queue:work')
            ->assertSuccessful();

        expect(File::exists($config))->toBeTrue()
            ->and(File::exists(public_path('vendor/pagerlite/app.js')))->toBeTrue();
    } finally {
        File::delete($config);
    }
});

it('can skip the migrations', function (): void {
    try {
        $this->artisan('pagerlite:install')
            ->expectsConfirmation('Run the database migrations now?', 'no')
            ->doesntExpectOutputToContain('Running migrations')
            ->assertSuccessful();
    } finally {
        File::delete(config_path('pagerlite.php'));
    }
});
