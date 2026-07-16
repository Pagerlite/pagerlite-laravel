<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\PagerLite;

beforeEach(function (): void {
    PagerLite::auth(fn (): bool => true);
});

it('lists incidents newest first', function (): void {
    $old = Incident::factory()->create(['created_at' => now()->subDay()]);
    $new = Incident::factory()->create(['created_at' => now()]);

    $this->get('/pagerlite')->assertInertia(
        fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Incidents/Index')
            ->count('incidents', 2)
            ->where('incidents.0.id', $new->id)
            ->where('incidents.1.id', $old->id),
    );
});
