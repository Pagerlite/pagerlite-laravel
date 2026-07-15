<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Pagerlite\Laravel\Enums\IncidentEventType;
use Pagerlite\Laravel\Models\Incident;
use Pagerlite\Laravel\Models\IncidentEvent;

/**
 * @extends Factory<IncidentEvent>
 */
final class IncidentEventFactory extends Factory
{
    protected $model = IncidentEvent::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'incident_id' => Incident::factory(),
            'member_id' => null,
            'actor_id' => null,
            'type' => IncidentEventType::Created,
            'meta' => null,
        ];
    }
}
