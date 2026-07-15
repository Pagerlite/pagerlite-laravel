<?php

declare(strict_types=1);

use Illuminate\Database\UniqueConstraintViolationException;
use Pagerlite\Laravel\Models\Member;

it('creates a member with a ulid primary key', function (): void {
    $member = Member::factory()->create();

    expect($member->id)->toHaveLength(26)
        ->and($member->exists)->toBeTrue();
});

it('casts the rotation position to an integer', function (): void {
    $member = Member::factory()->create(['position' => '2']);

    expect($member->position)->toBe(2);
});

it('requires a unique email', function (): void {
    Member::factory()->create(['email' => 'alice@example.com']);

    Member::factory()->create(['email' => 'alice@example.com']);
})->throws(UniqueConstraintViolationException::class);
