<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Actions;

use Pagerlite\Laravel\Models\Shift;

final class CreateShift
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function handle(array $attributes): Shift
    {
        return Shift::query()->create($attributes);
    }
}
