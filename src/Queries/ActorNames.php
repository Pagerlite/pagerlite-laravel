<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Queries;

use Illuminate\Database\Eloquent\Model;
use Pagerlite\Laravel\Models\Incident;

final class ActorNames
{
    /**
     * Names of the host-app users referenced by the incident, keyed by ID.
     *
     * @return array<string, string>
     */
    public function get(Incident $incident): array
    {
        $model = config('pagerlite.user_model');

        if (! is_string($model) || ! is_subclass_of($model, Model::class)) {
            return [];
        }

        $ids = $incident->events()
            ->whereNotNull('actor_id')
            ->pluck('actor_id')
            ->push($incident->acknowledged_by_id)
            ->filter()
            ->unique();

        $names = [];

        foreach ($model::query()->whereKey($ids->all())->pluck('name', new $model()->getKeyName()) as $id => $name) {
            if (is_string($name)) {
                $names[(string) $id] = $name;
            }
        }

        return $names;
    }
}
