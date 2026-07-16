<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Notifications\IncidentTriggered;
use Pagerlite\Laravel\Support\OnCallResolver;

final class EscalateIncident implements ShouldQueue
{
    use Queueable;

    public function __construct(public Incident $incident, public int $level) {}

    public function handle(OnCallResolver $resolver): void
    {
        $this->incident->refresh();

        if (! $this->incident->status->isOpen()) {
            return;
        }

        // Escalation walks the rotation once: level 0 was paged by
        // NotifyOnCall, so past the last member there is nobody left.
        if ($this->level >= Member::query()->whereNotNull('position')->count()) {
            return;
        }

        $member = $resolver->memberAtLevel($this->level);

        if (! $member instanceof Member) {
            return;
        }

        $member->notify(new IncidentTriggered($this->incident));

        $this->incident->update(['escalation_level' => $this->level]);

        $this->incident->events()->create([
            'type' => IncidentEventType::Escalated,
            'member_id' => $member->id,
        ]);

        $timeout = config('pagerlite.escalation.timeout');

        self::dispatch($this->incident, $this->level + 1)
            ->delay(is_int($timeout) ? $timeout : 300);
    }
}
