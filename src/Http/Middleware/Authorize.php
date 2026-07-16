<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Pagerlite\Laravel\PagerLite;
use Symfony\Component\HttpFoundation\Response;

final class Authorize
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(PagerLite::check($request), 403);

        return $next($request);
    }
}
