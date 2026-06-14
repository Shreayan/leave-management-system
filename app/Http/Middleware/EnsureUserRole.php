<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Role gate. Usage: ->middleware('role:MANAGER'). Must run after auth.token,
 * which guarantees an authenticated user exists.
 */
class EnsureUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (auth('sanctum')->user()?->role !== $role) {
            return response()->json([
                'error' => ['code' => 'FORBIDDEN', 'message' => 'Insufficient permissions'],
            ], 403);
        }

        return $next($request);
    }
}
