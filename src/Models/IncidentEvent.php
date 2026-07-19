<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Pagerlite\Laravel\Database\Factories\IncidentEventFactory;
use Pagerlite\Laravel\Enums\IncidentEventType;

/**
 * @property string $id
 * @property string $incident_id
 * @property string|null $member_id
 * @property string|null $actor_id
 * @property IncidentEventType $type
 * @property array<string, mixed>|null $meta
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
final class IncidentEvent extends Model
{
    /** @use HasFactory<IncidentEventFactory> */
    use HasFactory, HasUlids;

    protected $table = 'pagerlite_incident_events';

    protected $guarded = [];

    /**
     * @return BelongsTo<Incident, $this>
     */
    public function incident(): BelongsTo
    {
        return $this->belongsTo(Incident::class);
    }

    /**
     * @return BelongsTo<Member, $this>
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class)->withTrashed();
    }

    /**
     * Events that paged someone: the initial notification or an escalation.
     *
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function paged(Builder $query): void
    {
        $query->whereIn('type', [IncidentEventType::Notified, IncidentEventType::Escalated]);
    }

    /**
     * Events where the member was paged, as the on-call or by escalation.
     *
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function pagedTo(Builder $query, Member $member): void
    {
        $query->paged()->where('member_id', $member->id);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => IncidentEventType::class,
            'meta' => 'array',
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }
}
