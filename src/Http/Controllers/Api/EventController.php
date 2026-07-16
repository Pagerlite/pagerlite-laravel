<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Pagerlite\Laravel\Actions\RecordEvent;
use Pagerlite\Laravel\Http\Requests\StoreEventRequest;

final class EventController
{
    public function __invoke(StoreEventRequest $request, RecordEvent $action): JsonResponse
    {
        /** @var array{title: string, message?: string|null, service?: string|null} $data */
        $data = $request->validated();

        $incident = $action->handle(
            $data['title'],
            $data['message'] ?? null,
            $data['service'] ?? null,
        );

        return new JsonResponse([
            'id' => $incident->id,
            'status' => $incident->status,
        ], 201);
    }
}
