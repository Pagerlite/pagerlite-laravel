<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Pagerlite\Laravel\Actions\AcknowledgeIncident;
use Pagerlite\Laravel\Models\Incident;

final class IncidentAcknowledgeController
{
    public function __invoke(Request $request, Incident $incident, AcknowledgeIncident $action): RedirectResponse
    {
        $actorId = $request->user()?->getAuthIdentifier();

        abort_unless(is_string($actorId) || is_int($actorId), 403);

        $action->handle($incident, (string) $actorId);

        return back(fallback: route('pagerlite.dashboard'));
    }
}
