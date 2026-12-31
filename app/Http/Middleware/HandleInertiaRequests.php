<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    // Template Blade utama yang memuatkan Vue
    protected $rootView = 'app';

    /**
     * Data yang dihantar ke SEMUA halaman Vue (guna: usePage().props).
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ] : null,
            ],
            // Nombor lencana menu sidebar (staf sahaja, dikira bila perlu)
            'bilMenu' => fn () => $user?->isStaff() ? [
                'daftar' => \App\Models\Daftar::count(),
                'pelajar' => \App\Models\Pelajar::count(),
            ] : null,
            // Mesej sekali papar (selepas redirect)
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'pautanAkaun' => fn () => $request->session()->get('pautanAkaun'),
            ],
        ];
    }
}
