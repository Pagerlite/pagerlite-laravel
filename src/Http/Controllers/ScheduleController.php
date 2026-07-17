<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Models\Shift;

final class ScheduleController
{
    public function __invoke(): Response
    {
        $members = Member::query()->orderBy('name')->get();
        $shifts = Shift::query()
            ->with('member')
            ->whereHas('member')
            ->orderBy('starts_at')
            ->get();

        return Inertia::render('Schedule/Index', [
            'members' => $members,
            'shifts' => $shifts,
        ]);
    }
}
