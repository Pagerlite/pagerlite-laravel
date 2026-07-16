<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Pagerlite\Laravel\Actions\RestoreMember;
use Pagerlite\Laravel\Models\Member;

final class MemberRestoreController
{
    public function __invoke(Member $member, RestoreMember $action): RedirectResponse
    {
        $action->handle($member);

        return to_route('pagerlite.members.index');
    }
}
