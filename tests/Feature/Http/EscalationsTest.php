<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\PagerLite;

beforeEach(function (): void {
    PagerLite::auth(fn (): bool => true);
});

it('denies access when the gate rejects the request', function (): void {
    PagerLite::auth(fn (): bool => false);

    $this->get('/pagerlite/escalations')->assertForbidden();
});

it('lists the chain in order followed by members outside it', function (): void {
    $outside = Member::factory()->create(['position' => null]);
    $bob = Member::factory()->create(['position' => 1]);
    $alice = Member::factory()->create(['position' => 0]);

    $this->get('/pagerlite/escalations')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Escalations/Index')
            ->count('members', 3)
            ->where('members.0.id', $alice->id)
            ->where('members.1.id', $bob->id)
            ->where('members.2.id', $outside->id),
    );
});

it('reorders the chain', function (): void {
    $alice = Member::factory()->create(['position' => 1]);
    $bob = Member::factory()->create(['position' => 2]);
    $carol = Member::factory()->create(['position' => null]);

    $this->put('/pagerlite/escalations/order', [
        'members' => [$carol->id, $alice->id, $bob->id],
    ])->assertRedirect('/pagerlite/escalations');

    expect($carol->refresh()->position)->toBe(0)
        ->and($alice->refresh()->position)->toBe(1)
        ->and($bob->refresh()->position)->toBe(2);
});

it('validates the reorder payload', function (): void {
    $member = Member::factory()->create();

    $this->put('/pagerlite/escalations/order', ['members' => 'nope'])->assertInvalid(['members']);
    $this->put('/pagerlite/escalations/order', ['members' => ['unknown-id']])->assertInvalid(['members.0']);
    $this->put('/pagerlite/escalations/order', ['members' => [$member->id, $member->id]])->assertInvalid(['members.0']);
});
