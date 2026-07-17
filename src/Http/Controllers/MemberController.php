<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Pagerlite\Laravel\Actions\CreateMember;
use Pagerlite\Laravel\Actions\DeleteMember;
use Pagerlite\Laravel\Http\Requests\StoreMemberRequest;
use Pagerlite\Laravel\Models\Member;

final class MemberController
{
    public function index(): Response
    {
        return Inertia::render('Members/Index', [
            'members' => Member::query()->orderBy('name')->get(),
            'removed' => Member::onlyTrashed()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreMemberRequest $request, CreateMember $action): RedirectResponse
    {
        $action->handle($request->validated());

        return to_route('pagerlite.members.index');
    }

    public function destroy(Member $member, DeleteMember $action): RedirectResponse
    {
        $action->handle($member);

        return to_route('pagerlite.members.index');
    }
}
