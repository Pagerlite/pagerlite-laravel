<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Pagerlite\Laravel\Database\Factories\ShiftFactory;

/**
 * @property string $id
 * @property string $member_id
 * @property CarbonImmutable $starts_at
 * @property CarbonImmutable $ends_at
 */
final class Shift extends Model
{
    /** @use HasFactory<ShiftFactory> */
    use HasFactory, HasUlids;

    protected $table = 'pagerlite_shifts';

    protected $guarded = [];

    /**
     * @return BelongsTo<Member, $this>
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
        ];
    }
}
