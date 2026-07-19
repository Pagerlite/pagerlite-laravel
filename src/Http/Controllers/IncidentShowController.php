<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Illuminate\Support\Facades\Config;
use Inertia\Inertia;
use Inertia\Response;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Queries\ActorNames;

final class IncidentShowController
{
    public function __invoke(Incident $incident, ActorNames $actors): Response
    {
        return Inertia::render('Incidents/Show', [
            'incident' => $incident,
            'events' => $incident->events()->with('member')->get(),
            'actors' => $actors->get($incident),
            'timeout' => Config::integer('pagerlite.escalation.timeout'),
        ]);
    }
}
