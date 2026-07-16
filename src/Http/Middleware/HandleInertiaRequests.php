<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Middleware;

use Inertia\Middleware;

final class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'pagerlite::app';
}
