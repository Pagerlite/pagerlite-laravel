<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Actions;

use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Enums\IncidentStatus;
use Pagerlite\Laravel\Models\Incident;

final class ResolveIncident
{
    public function handle(Incident $incident, string $actorId): Incident
    {
        if ($incident->status->isResolved()) {
            return $incident;
        }

        $incident->update([
            'status' => IncidentStatus::Resolved,
        ]);

        $incident->events()->create([
            'type' => IncidentEventType::Resolved,
            'actor_id' => $actorId,
        ]);

        return $incident;
    }
}
