<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class VerifyToken
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = config('pagerlite.token');
        $provided = $request->bearerToken() ?? $request->route('token');

        abort_unless(is_string($token) && is_string($provided) && hash_equals($token, $provided), 401);

        return $next($request);
    }
}
