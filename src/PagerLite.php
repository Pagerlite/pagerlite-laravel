<?php

declare(strict_types=1);

namespace Pagerlite\Laravel;

use Closure;
use Illuminate\Http\Request;
use Pagerlite\Laravel\Actions\RecordEvent;
use Pagerlite\Laravel\Models\Incident;

final class PagerLite
{
    /**
     * @var (Closure(Request): bool)|null
     */
    private static ?Closure $authUsing = null;

    /**
     * Determine who can access the PagerLite dashboard.
     *
     * @param  (Closure(Request): bool)|null  $callback
     */
    public static function auth(?Closure $callback): void
    {
        self::$authUsing = $callback;
    }

    /**
     * Record an incident and page the on-call engineer.
     */
    public static function notify(string $title, ?string $message = null, ?string $service = null): Incident
    {
        return app(RecordEvent::class)->handle($title, $message, $service);
    }

    public static function check(Request $request): bool
    {
        $callback = self::$authUsing ?? function (): bool {
            return app()->environment('local');
        };

        return $callback($request);
    }
}
