<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sits between auth.token and role: a user who still has must_change_password
 * set can only reach the change-password endpoint (which deliberately does NOT
 * use this middleware). Everything else returns PASSWORD_CHANGE_REQUIRED.
 */
class EnsurePasswordChanged
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth('sanctum')->user()?->must_change_password === true) {
            return response()->json([
                'error' => ['code' => 'PASSWORD_CHANGE_REQUIRED', 'message' => 'You must change your password before continuing'],
            ], 403);
        }

        return $next($request);
    }
}
