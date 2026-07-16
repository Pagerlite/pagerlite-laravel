<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Actions;

use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Enums\IncidentStatus;
use Pagerlite\Laravel\Models\Incident;

final class AcknowledgeIncident
{
    public function handle(Incident $incident, string $actorId): Incident
    {
        if (! $incident->status->isOpen()) {
            return $incident;
        }

        $incident->update([
            'status' => IncidentStatus::Acknowledged,
            'acknowledged_by_id' => $actorId,
            'acknowledged_at' => now(),
        ]);

        $incident->events()->create([
            'type' => IncidentEventType::Acknowledged,
            'actor_id' => $actorId,
        ]);

        return $incident;
    }
}
