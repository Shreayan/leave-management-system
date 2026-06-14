<?php

use App\Http\Middleware\EnsurePasswordChanged;
use App\Http\Middleware\EnsureTokenIsValid;
use App\Http\Middleware\EnsureUserRole;
use App\Http\Middleware\WebAuth;
use App\Http\Middleware\WebRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth.token'       => EnsureTokenIsValid::class,
            'role'             => EnsureUserRole::class,
            'password.changed' => EnsurePasswordChanged::class,
            'web.auth'         => WebAuth::class,
            'web.role'         => WebRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
