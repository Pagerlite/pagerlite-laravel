<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Actions;

use Illuminate\Support\Facades\DB;
use Pagerlite\Laravel\Models\Member;

final class ReorderMembers
{
    /**
     * @param  list<string>  $memberIds
     */
    public function handle(array $memberIds): void
    {
        DB::transaction(function () use ($memberIds): void {
            foreach ($memberIds as $position => $id) {
                Member::query()->whereKey($id)->update(['position' => $position]);
            }
        });
    }
}
