<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Pagerlite\Laravel\Database\Factories\IncidentFactory;
use Pagerlite\Laravel\Enums\IncidentStatus;

/**
 * @property string $id
 * @property string $title
 * @property string|null $message
 * @property string|null $service
 * @property IncidentStatus $status
 * @property int $escalation_level
 * @property string|null $acknowledged_by_id
 * @property CarbonImmutable|null $acknowledged_at
 */
final class Incident extends Model
{
    /** @use HasFactory<IncidentFactory> */
    use HasFactory, HasUlids;

    protected $table = 'pagerlite_incidents';

    protected $guarded = [];

    /**
     * @return HasMany<IncidentEvent, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(IncidentEvent::class)->orderBy('created_at');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => IncidentStatus::class,
            'escalation_level' => 'integer',
            'acknowledged_at' => 'immutable_datetime',
        ];
    }
}
