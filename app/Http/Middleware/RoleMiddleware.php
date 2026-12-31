<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Semak role user sebelum masuk route.
 * Guna: ->middleware('role:admin,superadmin')
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Belum login -> ke halaman login
        if (! $user) {
            return redirect()->route('login');
        }

        // Role tak dibenarkan -> hantar ke halaman asal role tu
        if (! in_array($user->role, $roles, true)) {
            return redirect($user->homeUrl());
        }

        return $next($request);
    }
}
