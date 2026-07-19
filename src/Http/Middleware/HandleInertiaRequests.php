<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Pagerlite\Laravel\Enums\IncidentStatus;

final class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'pagerlite::app';

    public function version(Request $request): ?string
    {
        $asset = public_path('vendor/pagerlite/app.js');
        $version = is_file($asset) ? md5_file($asset) : null;

        return is_string($version) ? $version : parent::version($request);
    }

    /**
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $path = config('pagerlite.path');

        return [
            ...parent::share($request),
            'pagerlitePath' => '/'.(is_string($path) ? trim($path, '/') : 'pagerlite'),
            'statusStyles' => collect(IncidentStatus::cases())
                ->mapWithKeys(fn (IncidentStatus $status): array => [$status->value => $status->classes()])
                ->all(),
        ];
    }
}
