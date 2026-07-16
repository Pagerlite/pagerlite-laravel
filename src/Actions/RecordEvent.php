<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Actions;

use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Enums\IncidentStatus;
use Pagerlite\Laravel\Jobs\NotifyOnCall;
use Pagerlite\Laravel\Models\Incident;

final class RecordEvent
{
    public function handle(string $title, ?string $message = null, ?string $service = null): Incident
    {
        $incident = Incident::query()->create([
            'title' => $title,
            'message' => $message,
            'service' => $service,
            'status' => IncidentStatus::Open,
        ]);

        $incident->events()->create([
            'type' => IncidentEventType::Created,
        ]);

        NotifyOnCall::dispatch($incident);

        return $incident;
    }
}
