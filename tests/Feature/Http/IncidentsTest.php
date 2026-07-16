<?php

declare(strict_types=1);

use Illuminate\Auth\GenericUser;
use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Enums\IncidentStatus;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\PagerLite;

beforeEach(function (): void {
    PagerLite::auth(fn (): bool => true);
});

it('acknowledges an incident as the logged-in user', function (): void {
    $incident = Incident::factory()->create();

    $this->actingAs(new GenericUser(['id' => 42]))
        ->post("/pagerlite/incidents/{$incident->id}/acknowledge")
        ->assertRedirect('/pagerlite');

    $incident->refresh();

    expect($incident->status)->toBe(IncidentStatus::Acknowledged)
        ->and($incident->acknowledged_by_id)->toBe('42')
        ->and($incident->acknowledged_at)->not->toBeNull();

    $event = $incident->events()->sole();

    expect($event->type)->toBe(IncidentEventType::Acknowledged)
        ->and($event->actor_id)->toBe('42');
});

it('requires a logged-in user to acknowledge', function (): void {
    $incident = Incident::factory()->create();

    $this->post("/pagerlite/incidents/{$incident->id}/acknowledge")->assertForbidden();

    expect($incident->refresh()->status)->toBe(IncidentStatus::Open);
});

it('keeps the first acknowledgement when acknowledged twice', function (): void {
    $incident = Incident::factory()->create();

    $this->actingAs(new GenericUser(['id' => 42]))
        ->post("/pagerlite/incidents/{$incident->id}/acknowledge");

    $this->actingAs(new GenericUser(['id' => 99]))
        ->post("/pagerlite/incidents/{$incident->id}/acknowledge")
        ->assertRedirect('/pagerlite');

    $incident->refresh();

    expect($incident->acknowledged_by_id)->toBe('42')
        ->and($incident->events()->count())->toBe(1);
});

it('resolves an incident as the logged-in user', function (): void {
    $incident = Incident::factory()->acknowledged()->create();

    $this->actingAs(new GenericUser(['id' => 42]))
        ->post("/pagerlite/incidents/{$incident->id}/resolve")
        ->assertRedirect('/pagerlite');

    $incident->refresh();

    $event = $incident->events()->sole();

    expect($incident->status)->toBe(IncidentStatus::Resolved)
        ->and($event->type)->toBe(IncidentEventType::Resolved)
        ->and($event->actor_id)->toBe('42');
});

it('requires a logged-in user to resolve', function (): void {
    $incident = Incident::factory()->create();

    $this->post("/pagerlite/incidents/{$incident->id}/resolve")->assertForbidden();

    expect($incident->refresh()->status)->toBe(IncidentStatus::Open);
});

it('resolving a resolved incident is a no-op', function (): void {
    $incident = Incident::factory()->create();

    $this->actingAs(new GenericUser(['id' => 42]))
        ->post("/pagerlite/incidents/{$incident->id}/resolve");

    $this->actingAs(new GenericUser(['id' => 99]))
        ->post("/pagerlite/incidents/{$incident->id}/resolve")
        ->assertRedirect('/pagerlite');

    expect($incident->refresh()->events()->count())->toBe(1);
});

it('denies access when the gate rejects the request', function (): void {
    PagerLite::auth(fn (): bool => false);

    $incident = Incident::factory()->create();

    $this->actingAs(new GenericUser(['id' => 42]))
        ->post("/pagerlite/incidents/{$incident->id}/acknowledge")
        ->assertForbidden();
});
