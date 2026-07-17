<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Actions;

use Pagerlite\Laravel\Models\Shift;

final class DeleteShift
{
    public function handle(Shift $shift): void
    {
        $shift->delete();
    }
}
