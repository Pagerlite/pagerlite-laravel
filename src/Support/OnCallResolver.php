<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Support;

use Carbon\CarbonImmutable;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Models\Shift;

final class OnCallResolver
{
    public function currentShift(?CarbonImmutable $now = null): ?Shift
    {
        $now ??= CarbonImmutable::now();

        return Shift::query()
            ->whereHas('member')
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>', $now)
            ->orderByDesc('starts_at')
            ->first();
    }

    public function nextShift(?CarbonImmutable $now = null): ?Shift
    {
        $now ??= CarbonImmutable::now();

        return Shift::query()
            ->whereHas('member')
            ->where('starts_at', '>', $now)
            ->orderBy('starts_at')
            ->first();
    }

    public function current(?CarbonImmutable $now = null): ?Member
    {
        return $this->currentShift($now)?->member;
    }

    public function next(?CarbonImmutable $now = null): ?Member
    {
        return $this->nextShift($now)?->member;
    }

    /**
     * Level 0 is whoever the schedule puts on call right now. Levels above
     * that walk the escalation chain in order, skipping the level 0 member.
     */
    public function memberAtLevel(int $level, ?CarbonImmutable $now = null): ?Member
    {
        $current = $this->current($now);

        if ($level === 0) {
            return $current;
        }

        $chain = Member::query()->whereNotNull('position')->orderBy('position');

        if ($current instanceof Member) {
            $chain->whereKeyNot($current->id);
        }

        return $chain->get()->get($level - 1);
    }
}
