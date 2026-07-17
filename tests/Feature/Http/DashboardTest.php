<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Models\Shift;
use Pagerlite\Laravel\PagerLite;

beforeEach(function (): void {
    PagerLite::auth(fn (): bool => true);
});

it('lists recent incidents newest first', function (): void {
    $old = Incident::factory()->create(['created_at' => now()->subDay()]);
    $new = Incident::factory()->create(['created_at' => now()]);

    $this->get('/pagerlite')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Overview/Index')
            ->count('incidents', 2)
            ->where('incidents.0.id', $new->id)
            ->where('incidents.1.id', $old->id),
    );
});

it('limits the overview to the five most recent incidents', function (): void {
    Incident::factory()->count(6)->create();

    $this->get('/pagerlite')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Overview/Index')
            ->count('incidents', 5),
    );
});

it('shows who is on call now and next', function (): void {
    $alice = Member::factory()->create();
    $bob = Member::factory()->create();

    Shift::factory()->create(['member_id' => $alice->id]);
    Shift::factory()->create([
        'member_id' => $bob->id,
        'starts_at' => now()->addDay(),
        'ends_at' => now()->addDay()->addHours(8),
    ]);

    $this->get('/pagerlite')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Overview/Index')
            ->where('onCall.id', $alice->id)
            ->where('nextOnCall.id', $bob->id),
    );
});

it('shares the dashboard path with every page', function (): void {
    $this->get('/pagerlite')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->where('pagerlitePath', '/pagerlite'),
    );
});
