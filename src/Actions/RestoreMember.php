<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Actions;

use Pagerlite\Laravel\Models\Member;

final class RestoreMember
{
    public function handle(Member $member): void
    {
        $member->restore();
        $member->update(['position' => null]);
    }
}
