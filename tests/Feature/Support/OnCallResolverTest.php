<?php

declare(strict_types=1);

use Carbon\CarbonImmutable;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Models\Shift;
use Pagerlite\Laravel\Support\OnCallResolver;

it('resolves the member whose shift covers now', function (): void {
    $now = CarbonImmutable::parse('2026-07-17 12:00');
    $alice = Member::factory()->create();

    Shift::factory()->create([
        'member_id' => $alice->id,
        'starts_at' => $now->subHours(2),
        'ends_at' => $now->addHours(2),
    ]);

    expect(new OnCallResolver()->current($now)?->is($alice))->toBeTrue();
});

it('returns null when no shift covers now', function (): void {
    $now = CarbonImmutable::parse('2026-07-17 12:00');

    Shift::factory()->create([
        'starts_at' => $now->subHours(4),
        'ends_at' => $now->subHours(2),
    ]);

    Shift::factory()->create([
        'starts_at' => $now->addHours(2),
        'ends_at' => $now->addHours(4),
    ]);

    expect(new OnCallResolver()->current($now))->toBeNull();
});

it('prefers the most recently started covering shift', function (): void {
    $now = CarbonImmutable::parse('2026-07-17 12:00');
    $alice = Member::factory()->create();
    $bob = Member::factory()->create();

    Shift::factory()->create([
        'member_id' => $alice->id,
        'starts_at' => $now->subHours(4),
        'ends_at' => $now->addHours(8),
    ]);

    Shift::factory()->create([
        'member_id' => $bob->id,
        'starts_at' => $now->subHours(2),
        'ends_at' => $now->addHours(2),
    ]);

    expect(new OnCallResolver()->current($now)?->is($bob))->toBeTrue();
});

it('ignores shifts of removed members', function (): void {
    $now = CarbonImmutable::parse('2026-07-17 12:00');
    $alice = Member::factory()->create();

    Shift::factory()->create([
        'member_id' => $alice->id,
        'starts_at' => $now->subHours(2),
        'ends_at' => $now->addHours(2),
    ]);

    $alice->delete();

    expect(new OnCallResolver()->current($now))->toBeNull();
});

it('uses the current time by default', function (): void {
    $alice = Member::factory()->create();

    Shift::factory()->create(['member_id' => $alice->id]);

    expect(new OnCallResolver()->current()?->is($alice))->toBeTrue();
});

it('resolves the member of the next upcoming shift', function (): void {
    $now = CarbonImmutable::parse('2026-07-17 12:00');
    $bob = Member::factory()->create();
    $carol = Member::factory()->create();

    Shift::factory()->create([
        'member_id' => $carol->id,
        'starts_at' => $now->addHours(5),
        'ends_at' => $now->addHours(10),
    ]);

    Shift::factory()->create([
        'member_id' => $bob->id,
        'starts_at' => $now->addHours(2),
        'ends_at' => $now->addHours(5),
    ]);

    expect(new OnCallResolver()->nextShift($now)?->member?->is($bob))->toBeTrue();
});

it('treats level zero as the scheduled on-call member', function (): void {
    $now = CarbonImmutable::parse('2026-07-17 12:00');
    $alice = Member::factory()->create();

    Shift::factory()->create([
        'member_id' => $alice->id,
        'starts_at' => $now->subHours(2),
        'ends_at' => $now->addHours(2),
    ]);

    expect(new OnCallResolver()->memberAtLevel(0, $now)?->is($alice))->toBeTrue();
});

it('walks the escalation chain skipping the on-call member', function (): void {
    $now = CarbonImmutable::parse('2026-07-17 12:00');
    $alice = Member::factory()->create(['position' => 0]);
    $bob = Member::factory()->create(['position' => 1]);
    $carol = Member::factory()->create(['position' => 2]);

    Shift::factory()->create([
        'member_id' => $alice->id,
        'starts_at' => $now->subHours(2),
        'ends_at' => $now->addHours(2),
    ]);

    $resolver = new OnCallResolver;

    expect($resolver->memberAtLevel(1, $now)?->is($bob))->toBeTrue()
        ->and($resolver->memberAtLevel(2, $now)?->is($carol))->toBeTrue()
        ->and($resolver->memberAtLevel(3, $now))->toBeNull();
});

it('walks the chain from the top when nobody is on call', function (): void {
    $now = CarbonImmutable::parse('2026-07-17 12:00');
    $alice = Member::factory()->create(['position' => 0]);

    expect(new OnCallResolver()->memberAtLevel(1, $now)?->is($alice))->toBeTrue();
});

it('leaves members without a position out of the chain', function (): void {
    $now = CarbonImmutable::parse('2026-07-17 12:00');
    Member::factory()->create(['position' => null]);

    expect(new OnCallResolver()->memberAtLevel(1, $now))->toBeNull();
});
