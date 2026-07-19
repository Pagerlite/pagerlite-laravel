<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Pagerlite\Laravel\Models\IncidentEvent;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Queries\MonthlyOnCallDays;
use Pagerlite\Laravel\Queries\PagingStats;
use Pagerlite\Laravel\Support\OnCallResolver;

final class MemberShowController
{
    public function __invoke(
        Member $member,
        OnCallResolver $resolver,
        MonthlyOnCallDays $monthly,
        PagingStats $stats,
    ): Response {
        $shifts = $member->shifts()->orderByDesc('starts_at')->limit(10)->get();

        $recentPages = IncidentEvent::query()
            ->pagedTo($member)
            ->with('incident')
            ->latest('created_at')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return Inertia::render('Members/Show', [
            'member' => $member,
            'onCallNow' => $resolver->current()?->id === $member->id,
            'shifts' => $shifts,
            'monthly' => $monthly->get($member),
            'recentPages' => $recentPages,
            ...$stats->get($member),
        ]);
    }
}
