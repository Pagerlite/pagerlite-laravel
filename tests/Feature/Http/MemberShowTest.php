<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Enums\IncidentStatus;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Models\Shift;
use Pagerlite\Laravel\PagerLite;

beforeEach(function (): void {
    PagerLite::auth(fn (): bool => true);
});

it('shows a member with their on-call history', function (): void {
    $member = Member::factory()->create(['position' => 2]);

    Shift::factory()->create([
        'member_id' => $member->id,
        'starts_at' => now()->toImmutable()->utc()->startOfDay(),
        'ends_at' => now()->toImmutable()->utc()->startOfDay()->addDays(3),
    ]);

    $this->get("/pagerlite/members/{$member->id}")->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Members/Show')
            ->where('member.id', $member->id)
            ->where('onCallNow', true)
            ->count('shifts', 1)
            ->count('monthly', 6)
            ->where('monthly.5.days', 3)
            ->where('timesPaged', 0)
            ->where('incidentsInvolved', 0)
            ->where('incidentsResolved', 0)
            ->count('recentPages', 0),
    );
});

it('splits days on call across the months a shift spans', function (): void {
    $member = Member::factory()->create();

    $endOfMonth = now()->toImmutable()->utc()->startOfMonth()->addMonth();

    Shift::factory()->create([
        'member_id' => $member->id,
        'starts_at' => $endOfMonth->subDays(2),
        'ends_at' => $endOfMonth->addDays(4),
    ]);

    $this->get("/pagerlite/members/{$member->id}")->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Members/Show')
            ->where('monthly.5.days', 2),
    );
});

it('counts the incidents the member was paged for', function (): void {
    $member = Member::factory()->create();
    $bystander = Member::factory()->create();

    $resolved = Incident::factory()->create(['status' => IncidentStatus::Resolved]);
    $resolved->events()->create(['type' => IncidentEventType::Notified, 'member_id' => $member->id]);
    $resolved->events()->create(['type' => IncidentEventType::Escalated, 'member_id' => $member->id]);
    $resolved->events()->create(['type' => IncidentEventType::Escalated, 'member_id' => $bystander->id]);

    $open = Incident::factory()->create();
    $open->events()->create(['type' => IncidentEventType::Escalated, 'member_id' => $member->id]);
    $open->events()->create(['type' => IncidentEventType::Acknowledged, 'member_id' => $member->id]);

    $this->get("/pagerlite/members/{$member->id}")->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Members/Show')
            ->where('onCallNow', false)
            ->where('timesPaged', 3)
            ->where('incidentsInvolved', 2)
            ->where('incidentsResolved', 1)
            ->count('recentPages', 3)
            ->where('recentPages.0.incident.id', $open->id),
    );
});

it('shows removed members', function (): void {
    $member = Member::factory()->create();
    $member->delete();

    $this->get("/pagerlite/members/{$member->id}")->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Members/Show')
            ->where('member.id', $member->id),
    );
});

it('denies access when the gate rejects the request', function (): void {
    PagerLite::auth(fn (): bool => false);

    $member = Member::factory()->create();

    $this->get("/pagerlite/members/{$member->id}")->assertForbidden();
});
