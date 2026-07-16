<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Actions;

use Pagerlite\Laravel\Models\Member;

final class CreateMember
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function handle(array $attributes): Member
    {
        return Member::query()->create($attributes);
    }
}
