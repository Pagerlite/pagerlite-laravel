<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Pagerlite\Laravel\Database\Factories\MemberFactory;

/**
 * @property string $id
 * @property string $name
 * @property string $email
 * @property int|null $position
 * @property CarbonImmutable|null $deleted_at
 */
final class Member extends Model
{
    /** @use HasFactory<MemberFactory> */
    use HasFactory, HasUlids, Notifiable, SoftDeletes;

    protected $table = 'pagerlite_members';

    protected $guarded = [];

    /**
     * @return HasMany<Shift, $this>
     */
    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
        ];
    }
}
