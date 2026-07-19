<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia;
use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\PagerLite;
use Tests\Fixtures\User;

beforeEach(function (): void {
    PagerLite::auth(fn (): bool => true);
});

it('shows an incident with its event history', function (): void {
    $incident = Incident::factory()->create();
    $member = Member::factory()->create();

    $incident->events()->create(['type' => IncidentEventType::Created]);
    $incident->events()->create(['type' => IncidentEventType::Notified, 'member_id' => $member->id]);

    $this->get("/pagerlite/incidents/{$incident->id}")->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Incidents/Show')
            ->where('incident.id', $incident->id)
            ->count('events', 2)
            ->where('events.1.member.name', $member->name)
            ->where('actors', [])
            ->where('timeout', 300),
    );
});

it('resolves actor names from the host user model', function (): void {
    config()->set('pagerlite.user_model', User::class);

    Schema::create('users', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->string('email');
        $table->string('password');
        $table->timestamps();
    });

    $user = User::query()->create([
        'name' => 'Taylor',
        'email' => 'taylor@example.com',
        'password' => 'secret',
    ]);

    $incident = Incident::factory()->acknowledged()->create([
        'acknowledged_by_id' => (string) $user->getKey(),
    ]);

    $incident->events()->create([
        'type' => IncidentEventType::Acknowledged,
        'actor_id' => (string) $user->getKey(),
    ]);

    $this->get("/pagerlite/incidents/{$incident->id}")->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Incidents/Show')
            ->where('actors', [(string) $user->getKey() => 'Taylor']),
    );
});

it('leaves actors empty when the configured user model does not exist', function (): void {
    $incident = Incident::factory()->acknowledged()->create();

    $incident->events()->create([
        'type' => IncidentEventType::Acknowledged,
        'actor_id' => $incident->acknowledged_by_id,
    ]);

    $this->get("/pagerlite/incidents/{$incident->id}")->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Incidents/Show')
            ->where('actors', []),
    );
});

it('returns 404 for an unknown incident', function (): void {
    $this->get('/pagerlite/incidents/'.Str::ulid()->toBase32())->assertNotFound();
});

it('denies access when the gate rejects the request', function (): void {
    PagerLite::auth(fn (): bool => false);

    $incident = Incident::factory()->create();

    $this->get("/pagerlite/incidents/{$incident->id}")->assertForbidden();
});
