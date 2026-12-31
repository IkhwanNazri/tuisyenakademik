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
            // Kod QR dan profil ibu bapa
            'anakSaya' => fn () => $user?->role === \App\Models\User::ROLE_USER
                ? app(\App\Services\YuranBulanan::class)->senaraiAnak($user)
                    ->whereNotNull('pelajar_id')
                    ->map(fn (array $a) => ['daftar_id' => $a['daftar_id'], 'pelajar_id' => $a['pelajar_id'], 'nama' => $a['nama'], 'kelas' => $a['kelas']])
                    ->values()
                : null,
            // Alert kelas untuk ibu bapa (loceng dan alert di semua halaman)
            'alertKelas' => fn () => $user?->role === \App\Models\User::ROLE_USER
                ? app(\App\Services\KelasAkanDatang::class)->peringatan(
                    app(\App\Services\YuranBulanan::class)->senaraiAnak($user)->pluck('kelas')->unique()->all()
                )
                : [],
            // Mesej sekali papar (selepas redirect)
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'pautanAkaun' => fn () => $request->session()->get('pautanAkaun'),
            ],
        ];
    }
}
