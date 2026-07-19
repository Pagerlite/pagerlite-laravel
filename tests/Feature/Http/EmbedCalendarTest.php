<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Pagerlite\Laravel\Models\Shift;
use Pagerlite\Laravel\PagerLite;

it('shows the read-only calendar without logging in', function (): void {
    config()->set('pagerlite.embed_token', 'embed-secret');

    // Even with the dashboard gate closed: the embed link is its own door.
    PagerLite::auth(fn (): bool => false);

    $shift = Shift::factory()->create();

    $this->get('/pagerlite/embed/calendar/embed-secret')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Embed/Calendar')
            ->count('shifts', 1)
            ->where('shifts.0.id', $shift->id)
            ->where('shifts.0.member.name', $shift->member?->name),
    );
});

it('hides shifts of removed members', function (): void {
    config()->set('pagerlite.embed_token', 'embed-secret');

    $shift = Shift::factory()->create();
    $shift->member?->delete();

    $this->get('/pagerlite/embed/calendar/embed-secret')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Embed/Calendar')
            ->count('shifts', 0),
    );
});

it('is not found with a wrong token', function (): void {
    config()->set('pagerlite.embed_token', 'embed-secret');

    $this->get('/pagerlite/embed/calendar/wrong-token')->assertNotFound();
});

it('is not found when no embed token is configured', function (): void {
    $this->get('/pagerlite/embed/calendar/anything')->assertNotFound();
});

it('does not accept the ingestion token', function (): void {
    config()->set('pagerlite.token', 'ingest-secret');
    config()->set('pagerlite.embed_token', 'embed-secret');

    $this->get('/pagerlite/embed/calendar/ingest-secret')->assertNotFound();
});

it('names the route', function (): void {
    config()->set('pagerlite.embed_token', 'embed-secret');

    expect(route('pagerlite.embed.calendar', ['token' => 'embed-secret']))
        ->toEndWith('/pagerlite/embed/calendar/embed-secret');
});
