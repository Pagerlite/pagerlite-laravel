<?php

declare(strict_types=1);

use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Models\IncidentEvent;
use Pagerlite\Laravel\Models\Member;

it('belongs to an incident and optionally a member', function (): void {
    $event = IncidentEvent::factory()->create();

    expect($event->incident)->toBeInstanceOf(Incident::class)
        ->and($event->member)->toBeNull()
        ->and($event->actor_id)->toBeNull();
});

it('records the member that was notified', function (): void {
    $member = Member::factory()->create();

    $event = IncidentEvent::factory()->create([
        'member_id' => $member->id,
        'type' => IncidentEventType::Notified,
        'meta' => ['channels' => ['mail', 'slack']],
    ]);

    expect($event->type)->toBe(IncidentEventType::Notified)
        ->and($event->meta)->toBe(['channels' => ['mail', 'slack']])
        ->and($event->member?->id)->toBe($member->id);
});

it('records the host user that acknowledged', function (): void {
    $event = IncidentEvent::factory()->create([
        'actor_id' => '42',
        'type' => IncidentEventType::Acknowledged,
    ]);

    expect($event->type)->toBe(IncidentEventType::Acknowledged)
        ->and($event->actor_id)->toBe('42');
});

it('tracks timestamps', function (): void {
    $event = IncidentEvent::factory()->create();

    expect($event->created_at)->not->toBeNull()
        ->and($event->updated_at)->not->toBeNull();
});
