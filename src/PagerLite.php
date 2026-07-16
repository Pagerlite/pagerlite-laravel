<?php

declare(strict_types=1);

namespace Pagerlite\Laravel;

use Closure;
use Illuminate\Http\Request;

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

    public static function check(Request $request): bool
    {
        $callback = self::$authUsing ?? function (): bool {
            return app()->environment('local');
        };

        return $callback($request);
    }
}
