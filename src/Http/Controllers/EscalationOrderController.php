<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Pagerlite\Laravel\Actions\ReorderMembers;
use Pagerlite\Laravel\Http\Requests\ReorderMembersRequest;

final class EscalationOrderController
{
    public function __invoke(ReorderMembersRequest $request, ReorderMembers $action): RedirectResponse
    {
        /** @var list<string> $memberIds */
        $memberIds = $request->validated('members');

        $action->handle($memberIds);

        return to_route('pagerlite.escalations.index');
    }
}
