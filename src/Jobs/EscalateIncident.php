<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Config;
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

        $timeout = Config::integer('pagerlite.escalation.timeout');

        // The sync queue driver ignores job delays and runs this
        // immediately, which would page the whole chain at once. Never
        // escalate before the timeout has truly passed since the last page.
        $pagedRecently = $this->incident->events()
            ->paged()
            ->where('created_at', '>', now()->subSeconds($timeout))
            ->exists();

        if ($pagedRecently) {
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

        self::dispatch($this->incident, $this->level + 1)->delay($timeout);
    }
}
