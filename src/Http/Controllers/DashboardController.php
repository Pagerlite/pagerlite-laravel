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
        return Inertia::render('Overview/Index', [
            'incidents' => Incident::query()->latest()->orderByDesc('id')->limit(5)->get(),
            'onCall' => $resolver->current(),
            'nextOnCall' => $resolver->next(),
        ]);
    }
}
