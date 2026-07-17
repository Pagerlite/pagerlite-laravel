<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Actions;

use Pagerlite\Laravel\Models\Shift;

final class UpdateShift
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function handle(Shift $shift, array $attributes): Shift
    {
        $shift->update($attributes);

        return $shift;
    }
}
