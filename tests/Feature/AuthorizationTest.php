<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Inertia\Testing\AssertableInertia;
use Pagerlite\Laravel\PagerLite;

it('denies access by default outside the local environment', function (): void {
    $this->get('/pagerlite')->assertForbidden();
});

it('allows access by default in the local environment', function (): void {
    $this->app['env'] = 'local';

    $this->get('/pagerlite')->assertOk();
});

it('allows access when the auth callback returns true', function (): void {
    PagerLite::auth(fn (): bool => true);

    $this->get('/pagerlite')->assertOk();
});

it('denies access when the auth callback returns false', function (): void {
    PagerLite::auth(fn (): bool => false);

    $this->get('/pagerlite')->assertForbidden();
});

it('passes the request to the auth callback', function (): void {
    PagerLite::auth(function (Request $request): bool {
        return $request->header('X-Access-Key') === 'secret';
    });

    $this->get('/pagerlite', ['X-Access-Key' => 'secret'])->assertOk();
    $this->get('/pagerlite')->assertForbidden();
});

it('renders the incidents page for authorized users', function (): void {
    PagerLite::auth(fn (): bool => true);

    $this->get('/pagerlite')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page->component('Incidents/Index'),
    );
});

it('serves the dashboard through the package root view', function (): void {
    PagerLite::auth(fn (): bool => true);

    $this->get('/pagerlite')
        ->assertViewIs('pagerlite::app')
        ->assertSee('data-page', false);
});

it('names the dashboard route under the configured path', function (): void {
    expect(route('pagerlite.dashboard'))->toEndWith('/pagerlite');
});
