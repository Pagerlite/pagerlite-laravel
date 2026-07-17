<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Pagerlite\Laravel\Models\Incident;

final class IncidentController
{
    public function __invoke(): Response
    {
        $incidents = Incident::query()
            ->latest()
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Incidents/Index', [
            'incidents' => $incidents,
        ]);
    }
}
