<?php

declare(strict_types=1);

use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Notifications\IncidentTriggered;

it('pages by mail with the incident details', function (): void {
    $member = Member::factory()->create();
    $incident = Incident::factory()->create([
        'title' => 'Server down',
        'message' => 'CPU on fire',
        'service' => 'api',
    ]);

    $notification = new IncidentTriggered($incident);
    $mail = $notification->toMail($member);

    expect($notification->via($member))->toBe(['mail'])
        ->and($mail->subject)->toBe('[PagerLite] Server down')
        ->and($mail->actionUrl)->toBe(route('pagerlite.dashboard'))
        ->and(implode(' ', $mail->introLines))
        ->toContain('Server down')
        ->toContain('Service: api')
        ->toContain('CPU on fire');
});

it('omits the service and message lines when the incident has none', function (): void {
    $incident = Incident::factory()->create(['message' => null, 'service' => null]);

    $mail = new IncidentTriggered($incident)->toMail(Member::factory()->create());

    expect($mail->introLines)->toHaveCount(1);
});
