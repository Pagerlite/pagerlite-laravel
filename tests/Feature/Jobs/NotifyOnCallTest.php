<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Jobs\EscalateIncident;
use Pagerlite\Laravel\Jobs\NotifyOnCall;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Notifications\IncidentTriggered;
use Pagerlite\Laravel\Support\OnCallResolver;

beforeEach(function (): void {
    Notification::fake();
    Queue::fake();
});

it('notifies the on-call member and records it on the incident', function (): void {
    config(['pagerlite.rotation.starts_on' => '2026-01-05']);

    $alice = Member::factory()->create(['position' => 0]);
    $incident = Incident::factory()->create();

    new NotifyOnCall($incident)->handle(new OnCallResolver);

    Notification::assertSentTo(
        $alice,
        IncidentTriggered::class,
        fn (IncidentTriggered $notification): bool => $notification->incident->is($incident),
    );

    $event = $incident->events()->sole();

    expect($event->type)->toBe(IncidentEventType::Notified)
        ->and($event->member_id)->toBe($alice->id);
});

it('schedules an escalation after the configured timeout', function (): void {
    config(['pagerlite.rotation.starts_on' => '2026-01-05', 'pagerlite.escalation.timeout' => 600]);

    Member::factory()->create(['position' => 0]);
    $incident = Incident::factory()->create();

    new NotifyOnCall($incident)->handle(new OnCallResolver);

    Queue::assertPushed(
        EscalateIncident::class,
        fn (EscalateIncident $job): bool => $job->incident->is($incident)
            && $job->level === 1
            && $job->delay === 600,
    );
});

it('logs a warning when nobody is on call', function (): void {
    Log::shouldReceive('warning')->once();

    $incident = Incident::factory()->create();

    new NotifyOnCall($incident)->handle(new OnCallResolver);

    Notification::assertNothingSent();
    Queue::assertNothingPushed();

    expect($incident->events()->count())->toBe(0);
});
