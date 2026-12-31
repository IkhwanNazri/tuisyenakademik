<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Inertia: hantar data kongsi ke semua halaman Vue
        $middleware->web(append: [\App\Http\Middleware\HandleInertiaRequests::class]);

        // Toyyibpay hantar POST dari server mereka, tiada token CSRF
        $middleware->validateCsrfTokens(except: ['toyyibpay/callback']);

        // Alias middleware role: ->middleware('role:admin,superadmin')
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
