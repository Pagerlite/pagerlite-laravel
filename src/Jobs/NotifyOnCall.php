<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Notifications\IncidentTriggered;
use Pagerlite\Laravel\Support\OnCallResolver;

final class NotifyOnCall implements ShouldQueue
{
    use Queueable;

    public function __construct(public Incident $incident) {}

    public function handle(OnCallResolver $resolver): void
    {
        $member = $resolver->current();

        if (! $member instanceof Member) {
            Log::warning('PagerLite received an incident but nobody is on call.', [
                'incident_id' => $this->incident->id,
            ]);

            return;
        }

        $member->notify(new IncidentTriggered($this->incident));

        $this->incident->events()->create([
            'type' => IncidentEventType::Notified,
            'member_id' => $member->id,
        ]);

        $timeout = config('pagerlite.escalation.timeout');

        EscalateIncident::dispatch($this->incident, 1)
            ->delay(is_int($timeout) ? $timeout : 300);
    }
}
