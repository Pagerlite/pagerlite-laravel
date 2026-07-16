<?php

declare(strict_types=1);

use Carbon\CarbonImmutable;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Support\OnCallResolver;

function createRotation(): void
{
    Member::factory()->create(['name' => 'Alice', 'position' => 0]);
    Member::factory()->create(['name' => 'Bob', 'position' => 1]);
    Member::factory()->create(['name' => 'Carol', 'position' => 2]);

    config()->set('pagerlite.rotation.starts_on', '2026-07-13');
}

it('resolves the on-call member for each week of the rotation', function (string $now, string $expected): void {
    createRotation();

    $member = new OnCallResolver()->current(CarbonImmutable::parse($now, 'UTC'));

    expect($member?->name)->toBe($expected);
})->with([
    'start of week 0' => ['2026-07-13 00:00:00', 'Alice'],
    'mid week 0' => ['2026-07-16 12:00:00', 'Alice'],
    'end of week 0' => ['2026-07-19 23:59:59', 'Alice'],
    'start of week 1' => ['2026-07-20 00:00:00', 'Bob'],
    'week 2' => ['2026-07-29 08:00:00', 'Carol'],
    'week 3 wraps back around' => ['2026-08-04 08:00:00', 'Alice'],
]);

it('interprets week boundaries in the configured timezone', function (string $nowUtc, string $expected): void {
    createRotation();

    config()->set('pagerlite.rotation.timezone', 'America/New_York');

    $member = new OnCallResolver()->current(CarbonImmutable::parse($nowUtc, 'UTC'));

    expect($member?->name)->toBe($expected);
})->with([
    'sunday night in new york' => ['2026-07-20 03:59:00', 'Alice'],
    'monday midnight in new york' => ['2026-07-20 04:00:00', 'Bob'],
]);

it('cycles deterministically when the rotation starts in the future', function (string $now, string $expected): void {
    createRotation();

    config()->set('pagerlite.rotation.starts_on', '2026-08-03');

    $member = new OnCallResolver()->current(CarbonImmutable::parse($now, 'UTC'));

    expect($member?->name)->toBe($expected);
})->with([
    'one week before' => ['2026-07-28 00:00:00', 'Carol'],
    'three weeks before' => ['2026-07-15 00:00:00', 'Alice'],
]);

it('resolves the next member for escalation', function (): void {
    createRotation();

    $resolver = new OnCallResolver;
    $now = CarbonImmutable::parse('2026-07-16 12:00:00', 'UTC');

    expect($resolver->next($now)?->name)->toBe('Bob')
        ->and($resolver->memberAtLevel(2, $now)?->name)->toBe('Carol')
        ->and($resolver->memberAtLevel(3, $now)?->name)->toBe('Alice');
});

it('keeps paging the only member when the rotation has one member', function (): void {
    Member::factory()->create(['name' => 'Alice', 'position' => 0]);

    config()->set('pagerlite.rotation.starts_on', '2026-07-13');

    $resolver = new OnCallResolver;

    expect($resolver->current()?->name)->toBe('Alice')
        ->and($resolver->next()?->name)->toBe('Alice');
});

it('excludes unplaced members from the rotation', function (): void {
    createRotation();

    Member::factory()->create(['name' => 'Dave', 'position' => null]);

    $resolver = new OnCallResolver;
    $now = CarbonImmutable::parse('2026-08-04 08:00:00', 'UTC');

    expect($resolver->current($now)?->name)->toBe('Alice')
        ->and($resolver->next($now)?->name)->toBe('Bob');
});

it('excludes removed members from the rotation', function (): void {
    createRotation();

    Member::query()->where('name', 'Alice')->sole()->delete();

    $member = new OnCallResolver()->current(CarbonImmutable::parse('2026-07-16 12:00:00', 'UTC'));

    expect($member?->name)->toBe('Bob');
});

it('returns null when there are no members', function (): void {
    config()->set('pagerlite.rotation.starts_on', '2026-07-13');

    expect(new OnCallResolver()->current())->toBeNull();
});

it('returns null when the rotation start is not configured', function (): void {
    Member::factory()->create();

    config()->set('pagerlite.rotation.starts_on');

    expect(new OnCallResolver()->current())->toBeNull();
});

it('falls back to UTC when the timezone is not configured', function (): void {
    createRotation();

    config()->set('pagerlite.rotation.timezone');

    $member = new OnCallResolver()->current(CarbonImmutable::parse('2026-07-20 00:00:00', 'UTC'));

    expect($member?->name)->toBe('Bob');
});

it('uses the current time by default', function (): void {
    createRotation();

    $this->travelTo('2026-07-21 09:00:00');

    expect(new OnCallResolver()->current()?->name)->toBe('Bob');
});
