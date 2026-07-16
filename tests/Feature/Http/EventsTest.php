<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Queue;
use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Enums\IncidentStatus;
use Pagerlite\Laravel\Jobs\NotifyOnCall;
use Pagerlite\Laravel\Models\Incident;

beforeEach(function (): void {
    config(['pagerlite.token' => 'secret-token']);

    Queue::fake();
});

it('records an incident from a bearer token request', function (): void {
    $this->postJson('/pagerlite/api/events', [
        'title' => 'Server down',
        'message' => 'CPU on fire',
        'service' => 'api',
    ], ['Authorization' => 'Bearer secret-token'])
        ->assertCreated()
        ->assertJsonPath('status', 'open');

    $incident = Incident::query()->sole();

    expect($incident->title)->toBe('Server down')
        ->and($incident->message)->toBe('CPU on fire')
        ->and($incident->service)->toBe('api')
        ->and($incident->status)->toBe(IncidentStatus::Open)
        ->and($incident->events()->sole()->type)->toBe(IncidentEventType::Created);

    Queue::assertPushed(
        NotifyOnCall::class,
        fn (NotifyOnCall $job): bool => $job->incident->is($incident),
    );
});

it('records an incident from a request with the token in the URL', function (): void {
    $this->postJson('/pagerlite/api/events/secret-token', ['title' => 'Server down'])
        ->assertCreated();

    $incident = Incident::query()->sole();

    expect($incident->title)->toBe('Server down')
        ->and($incident->message)->toBeNull()
        ->and($incident->service)->toBeNull();

    Queue::assertPushed(NotifyOnCall::class);
});

it('rejects requests without a valid token', function (string $uri, array $headers): void {
    $this->postJson($uri, ['title' => 'Server down'], $headers)->assertUnauthorized();

    expect(Incident::query()->count())->toBe(0);

    Queue::assertNothingPushed();
})->with([
    'no token' => ['/pagerlite/api/events', []],
    'wrong bearer token' => ['/pagerlite/api/events', ['Authorization' => 'Bearer nope']],
    'wrong URL token' => ['/pagerlite/api/events/nope', []],
]);

it('rejects every request when no token is configured', function (): void {
    config(['pagerlite.token' => null]);

    $this->postJson('/pagerlite/api/events', ['title' => 'Server down'], [
        'Authorization' => 'Bearer secret-token',
    ])->assertUnauthorized();

    $this->postJson('/pagerlite/api/events', ['title' => 'Server down'])
        ->assertUnauthorized();
});

it('validates the event payload', function (): void {
    $this->postJson('/pagerlite/api/events', ['message' => 'no title'], [
        'Authorization' => 'Bearer secret-token',
    ])->assertUnprocessable()->assertJsonValidationErrors(['title']);
});

it('responds with JSON even without an Accept header', function (): void {
    $this->post('/pagerlite/api/events', [], ['Authorization' => 'Bearer secret-token'])
        ->assertUnprocessable()
        ->assertHeader('Content-Type', 'application/json');
});
