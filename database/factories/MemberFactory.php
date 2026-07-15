<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Pagerlite\Laravel\Models\Member;

/**
 * @extends Factory<Member>
 */
final class MemberFactory extends Factory
{
    protected $model = Member::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'slack_webhook_url' => null,
            'discord_webhook_url' => null,
            'position' => 0,
        ];
    }
}
