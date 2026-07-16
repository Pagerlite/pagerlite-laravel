<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Support;

use Carbon\CarbonImmutable;
use Pagerlite\Laravel\Models\Member;

final class OnCallResolver
{
    public function current(?CarbonImmutable $now = null): ?Member
    {
        return $this->memberAtLevel(0, $now);
    }

    public function next(?CarbonImmutable $now = null): ?Member
    {
        return $this->memberAtLevel(1, $now);
    }

    public function memberAtLevel(int $level, ?CarbonImmutable $now = null): ?Member
    {
        $members = Member::query()->whereNotNull('position')->orderBy('position')->get();
        $startsOn = config('pagerlite.rotation.starts_on');
        $timezone = config('pagerlite.rotation.timezone');

        if ($members->isEmpty() || ! is_string($startsOn) || $startsOn === '') {
            return null;
        }

        $timezone = is_string($timezone) ? $timezone : 'UTC';
        $start = CarbonImmutable::parse($startsOn, $timezone)->startOfDay();
        $now = ($now ?? CarbonImmutable::now())->setTimezone($timezone);

        $count = $members->count();
        $weeks = (int) floor($start->diffInDays($now) / 7);
        $index = (($weeks % $count) + $count) % $count;

        return $members->get(($index + $level) % $count);
    }
}
