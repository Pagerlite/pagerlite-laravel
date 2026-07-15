<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Pagerlite\Laravel\Enums\IncidentStatus;
use Pagerlite\Laravel\Models\Incident;

/**
 * @extends Factory<Incident>
 */
final class IncidentFactory extends Factory
{
    protected $model = Incident::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'message' => fake()->paragraph(),
            'service' => fake()->word(),
            'status' => IncidentStatus::Open,
            'escalation_level' => 0,
        ];
    }

    public function acknowledged(): self
    {
        return $this->state([
            'status' => IncidentStatus::Acknowledged,
            'acknowledged_by_id' => (string) fake()->randomNumber(),
            'acknowledged_at' => now(),
        ]);
    }
}
