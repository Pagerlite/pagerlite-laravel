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

        $token = is_string($token) ? $token : '';
        $provided = is_string($provided) ? $provided : '';

        abort_unless(
            boolean: $token && $provided && hash_equals($token, $provided),
            code: 401,
            message: 'Unauthorized',
        );

        return $next($request);
    }
}
