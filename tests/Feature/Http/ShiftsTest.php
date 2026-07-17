<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Models\Shift;
use Pagerlite\Laravel\PagerLite;

beforeEach(function (): void {
    PagerLite::auth(fn (): bool => true);
});

it('denies access when the gate rejects the request', function (): void {
    PagerLite::auth(fn (): bool => false);

    $this->get('/pagerlite/schedule')->assertForbidden();
});

it('shows the schedule with shifts and members', function (): void {
    $alice = Member::factory()->create(['name' => 'Alice']);
    $shift = Shift::factory()->create(['member_id' => $alice->id]);

    $this->get('/pagerlite/schedule')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Schedule/Index')
            ->count('shifts', 1)
            ->where('shifts.0.id', $shift->id)
            ->where('shifts.0.member.name', 'Alice')
            ->count('members', 1),
    );
});

it('hides shifts of removed members', function (): void {
    $alice = Member::factory()->create();
    Shift::factory()->create(['member_id' => $alice->id]);

    $alice->delete();

    $this->get('/pagerlite/schedule')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Schedule/Index')
            ->count('shifts', 0),
    );
});

it('creates a shift', function (): void {
    $alice = Member::factory()->create();
    $start = now()->toImmutable()->addDay()->setTime(9, 0);

    $this->post('/pagerlite/shifts', [
        'member_id' => $alice->id,
        'starts_at' => $start->toIso8601String(),
        'ends_at' => $start->addHours(8)->toIso8601String(),
    ])->assertRedirect('/pagerlite/schedule');

    $shift = Shift::query()->sole();

    expect($shift->member_id)->toBe($alice->id)
        ->and($shift->starts_at->hour)->toBe(9)
        ->and($shift->ends_at->hour)->toBe(17);
});

it('validates new shifts', function (callable $payload, string $invalid): void {
    $removed = Member::factory()->create(['email' => 'gone@example.com']);
    $removed->delete();

    $this->post('/pagerlite/shifts', $payload())->assertInvalid([$invalid]);

    expect(Shift::query()->count())->toBe(0);
})->with([
    'missing member' => [
        fn (): array => ['starts_at' => now()->addDay()->toIso8601String(), 'ends_at' => now()->addDay()->addHours(8)->toIso8601String()],
        'member_id',
    ],
    'unknown member' => [
        fn (): array => ['member_id' => 'unknown', 'starts_at' => now()->addDay()->toIso8601String(), 'ends_at' => now()->addDay()->addHours(8)->toIso8601String()],
        'member_id',
    ],
    'missing times' => [fn (): array => [], 'starts_at'],
    'ends before it starts' => [
        fn (): array => ['starts_at' => now()->addDay()->addHours(8)->toIso8601String(), 'ends_at' => now()->addDay()->toIso8601String()],
        'ends_at',
    ],
    'starts in the past' => [
        fn (): array => ['starts_at' => now()->subDays(3)->toIso8601String(), 'ends_at' => now()->subDays(3)->addHours(8)->toIso8601String()],
        'starts_at',
    ],
    'already over' => [
        fn (): array => ['starts_at' => now()->subDay()->toIso8601String(), 'ends_at' => now()->subHours(2)->toIso8601String()],
        'ends_at',
    ],
]);

it('rejects a second member on call at the same time', function (): void {
    $start = now()->toImmutable()->addDay()->setTime(9, 0);
    Shift::factory()->create(['starts_at' => $start, 'ends_at' => $start->addHours(8)]);
    $bob = Member::factory()->create();

    $this->post('/pagerlite/shifts', [
        'member_id' => $bob->id,
        'starts_at' => $start->addHours(4)->toIso8601String(),
        'ends_at' => $start->addHours(12)->toIso8601String(),
    ])->assertInvalid(['starts_at']);

    expect(Shift::query()->count())->toBe(1);
});

it('allows back-to-back shifts', function (): void {
    $start = now()->toImmutable()->addDay()->setTime(9, 0);
    Shift::factory()->create(['starts_at' => $start, 'ends_at' => $start->addHours(8)]);
    $bob = Member::factory()->create();

    $this->post('/pagerlite/shifts', [
        'member_id' => $bob->id,
        'starts_at' => $start->addHours(8)->toIso8601String(),
        'ends_at' => $start->addHours(16)->toIso8601String(),
    ])->assertRedirect('/pagerlite/schedule');

    expect(Shift::query()->count())->toBe(2);
});

it('rejects a shift for a removed member', function (): void {
    $removed = Member::factory()->create();
    $removed->delete();

    $this->post('/pagerlite/shifts', [
        'member_id' => $removed->id,
        'starts_at' => now()->addDay()->toIso8601String(),
        'ends_at' => now()->addDay()->addHours(8)->toIso8601String(),
    ])->assertInvalid(['member_id']);
});

it('moves a shift', function (): void {
    $shift = Shift::factory()->create();
    $start = now()->toImmutable()->addDay()->setTime(12, 0);

    $this->put("/pagerlite/shifts/{$shift->id}", [
        'starts_at' => $start->toIso8601String(),
        'ends_at' => $start->addHours(8)->toIso8601String(),
    ])->assertRedirect('/pagerlite/schedule');

    $shift->refresh();

    expect($shift->starts_at->day)->toBe($start->day)
        ->and($shift->starts_at->hour)->toBe(12)
        ->and($shift->ends_at->hour)->toBe(20);
});

it('extends a shift that already started', function (): void {
    $shift = Shift::factory()->create([
        'starts_at' => now()->subHours(2),
        'ends_at' => now()->addHours(6),
    ]);

    $this->put("/pagerlite/shifts/{$shift->id}", [
        'starts_at' => $shift->starts_at->toIso8601String(),
        'ends_at' => now()->addHours(12)->toIso8601String(),
    ])->assertRedirect('/pagerlite/schedule');
});

it('validates a move', function (): void {
    $shift = Shift::factory()->create();

    $this->put("/pagerlite/shifts/{$shift->id}", [
        'starts_at' => now()->addDay()->addHours(8)->toIso8601String(),
        'ends_at' => now()->addDay()->toIso8601String(),
    ])->assertInvalid(['ends_at']);
});

it('rejects moving a shift onto another shift', function (): void {
    $start = now()->toImmutable()->addDay()->setTime(9, 0);
    Shift::factory()->create(['starts_at' => $start, 'ends_at' => $start->addHours(8)]);
    $moved = Shift::factory()->create([
        'starts_at' => $start->addDay(),
        'ends_at' => $start->addDay()->addHours(8),
    ]);

    $this->put("/pagerlite/shifts/{$moved->id}", [
        'starts_at' => $start->addHours(4)->toIso8601String(),
        'ends_at' => $start->addHours(12)->toIso8601String(),
    ])->assertInvalid(['starts_at']);
});

it('rejects moving a shift wholly into the past', function (): void {
    $shift = Shift::factory()->create();

    $this->put("/pagerlite/shifts/{$shift->id}", [
        'starts_at' => now()->subDays(2)->toIso8601String(),
        'ends_at' => now()->subDays(2)->addHours(8)->toIso8601String(),
    ])->assertInvalid(['ends_at']);
});

it('deletes a shift', function (): void {
    $shift = Shift::factory()->create();

    $this->delete("/pagerlite/shifts/{$shift->id}")->assertRedirect('/pagerlite/schedule');

    expect(Shift::query()->count())->toBe(0);
});

it('returns 404 for an unknown shift', function (): void {
    $this->delete('/pagerlite/shifts/unknown')->assertNotFound();
});
