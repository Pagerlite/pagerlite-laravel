<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Queries;

use Pagerlite\Laravel\Enums\IncidentStatus;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Models\IncidentEvent;
use Pagerlite\Laravel\Models\Member;

final class PagingStats
{
    /**
     * How often the member was paged and how those incidents ended.
     *
     * @return array{timesPaged: int, incidentsInvolved: int, incidentsResolved: int}
     */
    public function get(Member $member): array
    {
        $incidentIds = IncidentEvent::query()->pagedTo($member)->distinct()->pluck('incident_id');

        $timesPaged = IncidentEvent::query()->pagedTo($member)->count();

        $incidentsResolved = Incident::query()
            ->whereKey($incidentIds)
            ->where('status', IncidentStatus::Resolved)
            ->count();

        return [
            'timesPaged' => $timesPaged,
            'incidentsInvolved' => $incidentIds->count(),
            'incidentsResolved' => $incidentsResolved,
        ];
    }
}
