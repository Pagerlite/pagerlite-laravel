<?php

declare(strict_types=1);

use Carbon\CarbonImmutable;
use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Enums\IncidentStatus;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Models\IncidentEvent;

it('creates an open incident by default', function (): void {
    $incident = Incident::factory()->create();

    expect($incident->status)->toBe(IncidentStatus::Open)
        ->and($incident->escalation_level)->toBe(0)
        ->and($incident->acknowledged_by_id)->toBeNull()
        ->and($incident->acknowledged_at)->toBeNull();
});

it('can be acknowledged', function (): void {
    $incident = Incident::factory()->acknowledged()->create();

    expect($incident->status)->toBe(IncidentStatus::Acknowledged)
        ->and($incident->acknowledged_by_id)->not->toBeNull()
        ->and($incident->acknowledged_at)->toBeInstanceOf(CarbonImmutable::class);
});

it('lists its events in chronological order', function (): void {
    $incident = Incident::factory()->create();

    $first = IncidentEvent::factory()->for($incident)->create([
        'type' => IncidentEventType::Created,
        'created_at' => now()->subMinute(),
    ]);
    $second = IncidentEvent::factory()->for($incident)->create([
        'type' => IncidentEventType::Notified,
        'created_at' => now(),
    ]);

    expect($incident->events->pluck('id')->all())->toBe([$first->id, $second->id]);
});
