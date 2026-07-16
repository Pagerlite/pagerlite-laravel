<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Actions;

use Pagerlite\Laravel\Models\Member;

final class DeleteMember
{
    public function handle(Member $member): void
    {
        $member->delete();
    }
}
