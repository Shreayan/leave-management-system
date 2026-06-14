<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Session-based gate for web pages: redirects to the login page when no
 * authenticated user is stored in the session.
 */
class WebAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! session()->has('auth_user')) {
            return redirect('/login');
        }

        return $next($request);
    }
}
