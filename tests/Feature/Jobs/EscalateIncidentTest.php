<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Jobs\EscalateIncident;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Notifications\IncidentTriggered;
use Pagerlite\Laravel\Support\OnCallResolver;

beforeEach(function (): void {
    Notification::fake();
    Queue::fake();

    config(['pagerlite.rotation.starts_on' => '2026-01-05']);
});

it('escalates an unacknowledged incident to the next engineer', function (): void {
    $alice = Member::factory()->create(['position' => 0]);
    $bob = Member::factory()->create(['position' => 1]);
    $incident = Incident::factory()->create();

    $this->travelTo('2026-01-07 09:00:00');

    new EscalateIncident($incident, 1)->handle(new OnCallResolver);

    $onCall = new OnCallResolver()->current();
    $next = new OnCallResolver()->next();

    Notification::assertSentTo($next, IncidentTriggered::class);
    Notification::assertNotSentTo($onCall, IncidentTriggered::class);

    $event = $incident->events()->sole();

    expect($incident->refresh()->escalation_level)->toBe(1)
        ->and($event->type)->toBe(IncidentEventType::Escalated)
        ->and($event->member_id)->toBe($next?->id);

    Queue::assertPushed(
        EscalateIncident::class,
        fn (EscalateIncident $job): bool => $job->incident->is($incident)
            && $job->level === 2
            && $job->delay === 300,
    );
});

it('stops once the incident is acknowledged', function (): void {
    Member::factory()->count(2)->sequence(
        ['position' => 0],
        ['position' => 1],
    )->create();
    $incident = Incident::factory()->acknowledged()->create();

    new EscalateIncident($incident, 1)->handle(new OnCallResolver);

    Notification::assertNothingSent();
    Queue::assertNothingPushed();

    expect($incident->refresh()->escalation_level)->toBe(0);
});

it('stops after every engineer in the rotation has been paged', function (): void {
    Member::factory()->count(2)->sequence(
        ['position' => 0],
        ['position' => 1],
    )->create();
    $incident = Incident::factory()->create();

    new EscalateIncident($incident, 2)->handle(new OnCallResolver);

    Notification::assertNothingSent();
    Queue::assertNothingPushed();
});

it('stops when the rotation cannot resolve a member', function (): void {
    config(['pagerlite.rotation.starts_on' => null]);

    Member::factory()->count(2)->sequence(
        ['position' => 0],
        ['position' => 1],
    )->create();
    $incident = Incident::factory()->create();

    new EscalateIncident($incident, 1)->handle(new OnCallResolver);

    Notification::assertNothingSent();
    Queue::assertNothingPushed();
});
