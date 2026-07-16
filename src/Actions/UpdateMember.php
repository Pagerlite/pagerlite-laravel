<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Actions;

use Pagerlite\Laravel\Models\Member;

final class UpdateMember
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function handle(Member $member, array $attributes): Member
    {
        $member->update($attributes);

        return $member;
    }
}
