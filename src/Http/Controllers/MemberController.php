<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Pagerlite\Laravel\Actions\CreateMember;
use Pagerlite\Laravel\Actions\DeleteMember;
use Pagerlite\Laravel\Actions\UpdateMember;
use Pagerlite\Laravel\Http\Requests\StoreMemberRequest;
use Pagerlite\Laravel\Http\Requests\UpdateMemberRequest;
use Pagerlite\Laravel\Models\Member;

final class MemberController
{
    public function index(): Response
    {
        return Inertia::render('Members/Index', [
            'members' => Member::query()->orderByRaw('position is null')->orderBy('position')->get(),
        ]);
    }

    public function store(StoreMemberRequest $request, CreateMember $action): RedirectResponse
    {
        $action->handle($request->validated());

        return to_route('pagerlite.members.index');
    }

    public function update(UpdateMemberRequest $request, Member $member, UpdateMember $action): RedirectResponse
    {
        $action->handle($member, $request->validated());

        return to_route('pagerlite.members.index');
    }

    public function destroy(Member $member, DeleteMember $action): RedirectResponse
    {
        $action->handle($member);

        return to_route('pagerlite.members.index');
    }
}
