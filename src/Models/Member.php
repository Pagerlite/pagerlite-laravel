<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Pagerlite\Laravel\Database\Factories\MemberFactory;

/**
 * @property string $id
 * @property string $name
 * @property string $email
 * @property string|null $slack_webhook_url
 * @property string|null $discord_webhook_url
 * @property int $position
 */
final class Member extends Model
{
    /** @use HasFactory<MemberFactory> */
    use HasFactory, HasUlids, Notifiable;

    protected $table = 'pagerlite_members';

    protected $guarded = [];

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
