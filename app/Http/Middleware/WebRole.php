<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Role gate for web pages. Usage: ->middleware('web.role:MANAGER').
 * Runs after web.auth, which guarantees a session user exists.
 */
class WebRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (session('auth_user.role') !== $role) {
            return redirect('/login');
        }

        return $next($request);
    }
}
