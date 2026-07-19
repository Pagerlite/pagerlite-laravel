<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Queries;

use Carbon\CarbonImmutable;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Models\Shift;

final class MonthlyOnCallDays
{
    /**
     * Days on call per calendar month (UTC, matching the schedule) over the
     * last six months, oldest first.
     *
     * @return list<array{month: string, days: int}>
     */
    public function get(Member $member): array
    {
        $months = [];
        $current = CarbonImmutable::now('UTC')->startOfMonth();

        for ($i = 5; $i >= 0; $i--) {
            $start = $current->subMonthsNoOverflow($i);
            $end = $start->addMonthNoOverflow();

            $days = $member->shifts()
                ->overlapping($start, $end)
                ->get()
                ->sum(fn (Shift $shift): float => $shift->daysWithin($start, $end));

            $months[] = ['month' => $start->format('M Y'), 'days' => (int) round($days)];
        }

        return $months;
    }
}
