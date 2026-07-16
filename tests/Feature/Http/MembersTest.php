<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Models\IncidentEvent;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\PagerLite;

beforeEach(function (): void {
    PagerLite::auth(fn (): bool => true);
});

it('denies access when the gate rejects the request', function (): void {
    PagerLite::auth(fn (): bool => false);

    $this->get('/pagerlite/members')->assertForbidden();
});

it('lists members ordered by rotation position', function (): void {
    $bob = Member::factory()->create(['name' => 'Bob', 'position' => 1]);
    $alice = Member::factory()->create(['name' => 'Alice', 'position' => 0]);

    $this->get('/pagerlite/members')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Members/Index')
            ->count('members', 2)
            ->where('members.0.id', $alice->id)
            ->where('members.1.id', $bob->id),
    );
});

it('creates a member without a rotation position', function (): void {
    $this->post('/pagerlite/members', [
        'name' => 'Alice',
        'email' => 'alice@example.com',
    ])->assertRedirect('/pagerlite/members');

    $alice = Member::query()->where('email', 'alice@example.com')->sole();

    expect($alice->name)->toBe('Alice')
        ->and($alice->position)->toBeNull();
});

it('lists unplaced members after the rotation', function (): void {
    $unplaced = Member::factory()->create(['position' => null]);
    $bob = Member::factory()->create(['position' => 1]);
    $alice = Member::factory()->create(['position' => 0]);

    $this->get('/pagerlite/members')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Members/Index')
            ->where('members.0.id', $alice->id)
            ->where('members.1.id', $bob->id)
            ->where('members.2.id', $unplaced->id),
    );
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

it('updates a member', function (): void {
    $member = Member::factory()->create(['name' => 'Alice', 'position' => 2]);

    $this->put("/pagerlite/members/{$member->id}", [
        'name' => 'Alice Cooper',
        'email' => $member->email,
    ])->assertRedirect('/pagerlite/members');

    $member->refresh();

    expect($member->name)->toBe('Alice Cooper')
        ->and($member->position)->toBe(2);
});

it('rejects an email that belongs to another member', function (): void {
    Member::factory()->create(['email' => 'taken@example.com']);
    $member = Member::factory()->create();

    $this->put("/pagerlite/members/{$member->id}", [
        'name' => 'Alice',
        'email' => 'taken@example.com',
    ])->assertInvalid(['email']);
});

it('removes a member from the rotation but keeps their history', function (): void {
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

it('rejects the email of a removed member', function (): void {
    $alice = Member::factory()->create(['email' => 'alice@example.com']);

    $this->delete("/pagerlite/members/{$alice->id}");

    $this->post('/pagerlite/members', [
        'name' => 'Alice Cooper',
        'email' => 'alice@example.com',
    ])->assertInvalid(['email']);
});

it('restores a removed member as unplaced', function (): void {
    $alice = Member::factory()->create(['position' => 3]);
    $alice->delete();

    $this->post("/pagerlite/members/{$alice->id}/restore")->assertRedirect('/pagerlite/members');

    $restored = Member::query()->find($alice->id);

    expect($restored)->not->toBeNull()
        ->and($restored?->position)->toBeNull();
});

it('reorders the rotation', function (): void {
    $alice = Member::factory()->create(['position' => 1]);
    $bob = Member::factory()->create(['position' => 2]);
    $carol = Member::factory()->create(['position' => 3]);

    $this->put('/pagerlite/members/order', [
        'members' => [$carol->id, $alice->id, $bob->id],
    ])->assertRedirect('/pagerlite/members');

    expect($carol->refresh()->position)->toBe(0)
        ->and($alice->refresh()->position)->toBe(1)
        ->and($bob->refresh()->position)->toBe(2);
});

it('validates the reorder payload', function (): void {
    $member = Member::factory()->create();

    $this->put('/pagerlite/members/order', ['members' => 'nope'])->assertInvalid(['members']);
    $this->put('/pagerlite/members/order', ['members' => ['unknown-id']])->assertInvalid(['members.0']);
    $this->put('/pagerlite/members/order', ['members' => [$member->id, $member->id]])->assertInvalid(['members.0']);
});

it('returns 404 for an unknown member', function (): void {
    $this->delete('/pagerlite/members/unknown')->assertNotFound();
});
