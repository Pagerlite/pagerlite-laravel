<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Queue;
use Pagerlite\Laravel\Enums\IncidentStatus;
use Pagerlite\Laravel\Jobs\NotifyOnCall;
use Pagerlite\Laravel\PagerLite;

it('records an incident and pages the on-call engineer through notify', function (): void {
    Queue::fake();

    $incident = PagerLite::notify('Server down', 'CPU on fire', 'api');

    expect($incident->title)->toBe('Server down')
        ->and($incident->message)->toBe('CPU on fire')
        ->and($incident->service)->toBe('api')
        ->and($incident->status)->toBe(IncidentStatus::Open);

    Queue::assertPushed(
        NotifyOnCall::class,
        fn (NotifyOnCall $job): bool => $job->incident->is($incident),
    );
});
