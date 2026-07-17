<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Pagerlite\Laravel\Actions\CreateShift;
use Pagerlite\Laravel\Actions\DeleteShift;
use Pagerlite\Laravel\Actions\UpdateShift;
use Pagerlite\Laravel\Http\Requests\StoreShiftRequest;
use Pagerlite\Laravel\Http\Requests\UpdateShiftRequest;
use Pagerlite\Laravel\Models\Shift;

final class ShiftController
{
    public function store(StoreShiftRequest $request, CreateShift $action): RedirectResponse
    {
        $action->handle($request->validated());

        return to_route('pagerlite.schedule');
    }

    public function update(UpdateShiftRequest $request, Shift $shift, UpdateShift $action): RedirectResponse
    {
        $action->handle($shift, $request->validated());

        return to_route('pagerlite.schedule');
    }

    public function destroy(Shift $shift, DeleteShift $action): RedirectResponse
    {
        $action->handle($shift);

        return to_route('pagerlite.schedule');
    }
}
