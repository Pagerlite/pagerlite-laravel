<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Pagerlite\Laravel\Models\Shift;

final class EmbedCalendarController
{
    public function __invoke(): Response
    {
        return Inertia::render('Embed/Calendar', [
            'shifts' => Shift::query()
                ->with('member')
                ->whereHas('member')
                ->orderBy('starts_at')
                ->get(),
        ]);
    }
}
