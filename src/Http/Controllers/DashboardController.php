<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Pagerlite\Laravel\Models\Incident;

final class DashboardController
{
    public function __invoke(): Response
    {
        return Inertia::render('Incidents/Index', [
            'incidents' => Incident::query()->latest()->orderByDesc('id')->get(),
        ]);
    }
}
