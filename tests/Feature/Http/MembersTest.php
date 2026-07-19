<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Models\IncidentEvent;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Models\Shift;
use Pagerlite\Laravel\PagerLite;
use Pagerlite\Laravel\Support\OnCallResolver;

beforeEach(function (): void {
    PagerLite::auth(fn (): bool => true);
});

it('denies access when the gate rejects the request', function (): void {
    PagerLite::auth(fn (): bool => false);

    $this->get('/pagerlite/members')->assertForbidden();
});

it('lists members alphabetically along with removed ones', function (): void {
    $bob = Member::factory()->create(['name' => 'Bob']);
    $alice = Member::factory()->create(['name' => 'Alice']);
    $removed = Member::factory()->create(['name' => 'Carol']);
    $removed->delete();

    $this->get('/pagerlite/members')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Members/Index')
            ->count('members', 2)
            ->where('members.0.id', $alice->id)
            ->where('members.1.id', $bob->id)
            ->count('removed', 1)
            ->where('removed.0.id', $removed->id),
    );
});

it('creates a member outside the escalation chain', function (): void {
    $this->post('/pagerlite/members', [
        'name' => 'Alice',
        'email' => 'alice@example.com',
    ])->assertRedirect('/pagerlite/members');

    $alice = Member::query()->where('email', 'alice@example.com')->sole();

    expect($alice->name)->toBe('Alice')
        ->and($alice->position)->toBeNull();
});

it('validates new members', function (array $payload, string $invalid): void {
    Member::factory()->create(['email' => 'taken@example.com']);

    $this->post('/pagerlite/members', $payload)->assertInvalid([$invalid]);
})->with([
    'missing name' => [['email' => 'alice@example.com'], 'name'],
    'missing email' => [['name' => 'Alice'], 'email'],
    'invalid email' => [['name' => 'Alice', 'email' => 'nope'], 'email'],
    'duplicate email' => [['name' => 'Alice', 'email' => 'taken@example.com'], 'email'],
]);

it('removes a member but keeps their history', function (): void {
    $member = Member::factory()->create();
    $event = IncidentEvent::factory()->create([
        'member_id' => $member->id,
        'type' => IncidentEventType::Notified,
    ]);

    $this->delete("/pagerlite/members/{$member->id}")->assertRedirect('/pagerlite/members');

    expect(Member::query()->find($member->id))->toBeNull()
        ->and(Member::withTrashed()->find($member->id))->not->toBeNull()
        ->and($event->refresh()->member_id)->toBe($member->id)
        ->and($event->member?->name)->toBe($member->name);
});

it('takes a removed member off call from today onward but keeps past days', function (): void {
    $member = Member::factory()->create();
    $today = now()->toImmutable()->utc()->startOfDay();

    $past = Shift::factory()->create([
        'member_id' => $member->id,
        'starts_at' => $today->subDays(10),
        'ends_at' => $today->subDays(5),
    ]);
    $running = Shift::factory()->create([
        'member_id' => $member->id,
        'starts_at' => $today->subDays(2),
        'ends_at' => $today->addDays(2),
    ]);
    $future = Shift::factory()->create([
        'member_id' => $member->id,
        'starts_at' => $today->addDays(7),
        'ends_at' => $today->addDays(14),
    ]);
    $other = Shift::factory()->create([
        'starts_at' => $today->addDays(20),
        'ends_at' => $today->addDays(27),
    ]);

    $this->delete("/pagerlite/members/{$member->id}")->assertRedirect('/pagerlite/members');

    expect(Shift::query()->find($future->id))->toBeNull()
        ->and($past->refresh()->ends_at)->toEqual($today->subDays(5))
        ->and($running->refresh()->ends_at)->toEqual($today)
        ->and(Shift::query()->find($other->id))->not->toBeNull();
});

it('restores a member with their past shifts only', function (): void {
    $member = Member::factory()->create();
    $today = now()->toImmutable()->utc()->startOfDay();

    Shift::factory()->create([
        'member_id' => $member->id,
        'starts_at' => $today->subDays(10),
        'ends_at' => $today->subDays(5),
    ]);
    Shift::factory()->create([
        'member_id' => $member->id,
        'starts_at' => $today,
        'ends_at' => $today->addDays(7),
    ]);

    $this->delete("/pagerlite/members/{$member->id}");
    $this->post("/pagerlite/members/{$member->id}/restore");

    expect($member->refresh()->shifts()->count())->toBe(1)
        ->and($member->shifts()->sole()->ends_at->isPast())->toBeTrue()
        ->and(app(OnCallResolver::class)->current())->toBeNull();
});

it('rejects the email of a removed member', function (): void {
    $alice = Member::factory()->create(['email' => 'alice@example.com']);

    $this->delete("/pagerlite/members/{$alice->id}");

    $this->post('/pagerlite/members', [
        'name' => 'Alice Cooper',
        'email' => 'alice@example.com',
    ])->assertInvalid(['email']);
});

it('restores a removed member outside the escalation chain', function (): void {
    $alice = Member::factory()->create(['position' => 3]);
    $alice->delete();

    $this->post("/pagerlite/members/{$alice->id}/restore")->assertRedirect('/pagerlite/members');

    $restored = Member::query()->find($alice->id);

    expect($restored)->not->toBeNull()
        ->and($restored?->position)->toBeNull();
});

it('returns 404 for an unknown member', function (): void {
    $this->delete('/pagerlite/members/unknown')->assertNotFound();
});
