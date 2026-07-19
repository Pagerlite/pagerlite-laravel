<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Actions;

use Carbon\CarbonImmutable;
use Pagerlite\Laravel\Models\Member;

final class DeleteMember
{
    public function handle(Member $member): void
    {
        $today = CarbonImmutable::now('UTC')->startOfDay();

        // Take them off call from today onward, but keep their past days:
        // shifts that start today or later go away, and a shift already
        // running is cut off at today's boundary. Restoring the member
        // brings back their history only.
        $member->shifts()->where('starts_at', '>=', $today)->delete();
        $member->shifts()->where('ends_at', '>', $today)->update(['ends_at' => $today]);

        $member->delete();
    }
}
