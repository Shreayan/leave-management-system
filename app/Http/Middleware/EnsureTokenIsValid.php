<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * First gate of every protected route: requires a valid Sanctum bearer token.
 * On success the authenticated user is set on the default guard so controllers
 * can simply call auth()->user().
 */
class EnsureTokenIsValid
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth('sanctum')->check()) {
            return response()->json([
                'error' => ['code' => 'UNAUTHENTICATED', 'message' => 'Unauthenticated'],
            ], 401);
        }

        auth()->setUser(auth('sanctum')->user());

        return $next($request);
    }
}
