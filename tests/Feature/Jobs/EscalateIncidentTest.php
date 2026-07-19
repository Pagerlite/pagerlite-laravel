<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Jobs\EscalateIncident;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Models\Shift;
use Pagerlite\Laravel\Notifications\IncidentTriggered;
use Pagerlite\Laravel\Support\OnCallResolver;

beforeEach(function (): void {
    Notification::fake();
    Queue::fake();
});

it('escalates an unacknowledged incident to the next member of the chain', function (): void {
    $alice = Member::factory()->create(['position' => 0]);
    $bob = Member::factory()->create(['position' => 1]);
    Shift::factory()->create(['member_id' => $alice->id]);
    $incident = Incident::factory()->create();

    new EscalateIncident($incident, 1)->handle(new OnCallResolver);

    Notification::assertSentTo($bob, IncidentTriggered::class);
    Notification::assertNotSentTo($alice, IncidentTriggered::class);

    $event = $incident->events()->sole();

    expect($incident->refresh()->escalation_level)->toBe(1)
        ->and($event->type)->toBe(IncidentEventType::Escalated)
        ->and($event->member_id)->toBe($bob->id);

    Queue::assertPushed(
        EscalateIncident::class,
        fn (EscalateIncident $job): bool => $job->incident->is($incident)
            && $job->level === 2
            && $job->delay === 300,
    );
});

it('does not escalate before the timeout has passed since the last page', function (): void {
    $alice = Member::factory()->create(['position' => 0]);
    $bob = Member::factory()->create(['position' => 1]);
    Shift::factory()->create(['member_id' => $alice->id]);
    $incident = Incident::factory()->create();

    // The sync queue driver runs delayed jobs immediately; the on-call
    // member was paged just now, so the chain must not fire.
    $incident->events()->create([
        'type' => IncidentEventType::Notified,
        'member_id' => $alice->id,
    ]);

    new EscalateIncident($incident, 1)->handle(new OnCallResolver);

    Notification::assertNotSentTo($bob, IncidentTriggered::class);
    Queue::assertNothingPushed();

    expect($incident->refresh()->escalation_level)->toBe(0);
});

it('escalates once the timeout has passed since the last page', function (): void {
    $alice = Member::factory()->create(['position' => 0]);
    $bob = Member::factory()->create(['position' => 1]);
    Shift::factory()->create(['member_id' => $alice->id]);
    $incident = Incident::factory()->create();

    $incident->events()->create([
        'type' => IncidentEventType::Notified,
        'member_id' => $alice->id,
        'created_at' => now()->subSeconds(301),
    ]);

    new EscalateIncident($incident, 1)->handle(new OnCallResolver);

    Notification::assertSentTo($bob, IncidentTriggered::class);
});

it('stops once the incident is acknowledged', function (): void {
    Member::factory()->create(['position' => 0]);
    Member::factory()->create(['position' => 1]);
    $incident = Incident::factory()->acknowledged()->create();

    new EscalateIncident($incident, 1)->handle(new OnCallResolver);

    Notification::assertNothingSent();
    Queue::assertNothingPushed();

    expect($incident->refresh()->escalation_level)->toBe(0);
});

it('stops when the chain is exhausted', function (): void {
    $alice = Member::factory()->create(['position' => 0]);
    Shift::factory()->create(['member_id' => $alice->id]);
    $incident = Incident::factory()->create();

    new EscalateIncident($incident, 1)->handle(new OnCallResolver);

    Notification::assertNothingSent();
    Queue::assertNothingPushed();
});

it('pages the chain even when nobody is on call', function (): void {
    $alice = Member::factory()->create(['position' => 0]);
    $incident = Incident::factory()->create();

    new EscalateIncident($incident, 1)->handle(new OnCallResolver);

    Notification::assertSentTo($alice, IncidentTriggered::class);
});
