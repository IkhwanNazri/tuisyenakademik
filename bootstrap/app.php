<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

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
        // 419 (halaman terlalu lama terbuka, atau cookie lama): kembali dan minta cuba lagi, bukan skrin "Page Expired"
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            if ($response->getStatusCode() !== 419 || ($request->expectsJson() && ! $request->header('X-Inertia'))) {
                return $response;
            }

            $kembali = back(fallback: '/login')->with('error', 'Halaman ini sudah lama terbuka. Sila cuba sekali lagi.');

            // Cookie daripada tetapan SESSION_DOMAIN yang lama menutup cookie baru, jadi setiap cubaan gagal. Buang.
            if (! config('session.domain')) {
                foreach (['XSRF-TOKEN', config('session.cookie')] as $nama) {
                    $kembali->withCookie(Cookie::forget($nama, '/', $request->getHost()));
                }
            }

            return $kembali;
        });
    })->create();
