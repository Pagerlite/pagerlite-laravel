<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Database\Factories;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Pagerlite\Laravel\Models\Member;
use Pagerlite\Laravel\Models\Shift;

/**
 * @extends Factory<Shift>
 */
final class ShiftFactory extends Factory
{
    protected $model = Shift::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = CarbonImmutable::now()->startOfHour();

        return [
            'member_id' => Member::factory(),
            'starts_at' => $start,
            'ends_at' => $start->addHours(8),
        ];
    }
}
