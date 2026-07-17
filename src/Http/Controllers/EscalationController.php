<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Pagerlite\Laravel\Models\Member;

final class EscalationController
{
    public function __invoke(): Response
    {
        $members = Member::query()
                ->orderByRaw('position is null')
                ->orderBy('position')
                ->get();

        return Inertia::render('Escalations/Index', [
            'members' => $members,
        ]);
    }
}
