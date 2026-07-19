<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Support\OnCallResolver;

final class DashboardController
{
    public function __invoke(OnCallResolver $resolver): Response
    {
        $current = $resolver->currentShift();
        $next = $resolver->nextShift();

        return Inertia::render('Overview/Index', [
            'incidents' => Incident::query()->latest()->orderByDesc('id')->limit(5)->get(),
            'onCall' => $current?->member,
            'nextOnCall' => $next?->member,
            'onCallShift' => $current?->only(['starts_at', 'ends_at']),
            'nextShift' => $next?->only(['starts_at', 'ends_at']),
        ]);
    }
}
