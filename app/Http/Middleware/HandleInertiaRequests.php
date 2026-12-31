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
                    'ic' => $user->ic, // milik sendiri sahaja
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
            // Peringatan kelas: ibu bapa ikut kelas anak, guru ikut kelas yang diajar
            'alertKelas' => fn () => match ($user?->role) {
                \App\Models\User::ROLE_USER => app(\App\Services\KelasAkanDatang::class)->peringatan(
                    app(\App\Services\YuranBulanan::class)->senaraiAnak($user)->pluck('kelas')->unique()->all()
                ),
                \App\Models\User::ROLE_GURU => app(\App\Services\KelasAkanDatang::class)->peringatan($user->kelasDiajar()),
                default => [],
            },
            // Yuran bulan ini yang belum habis dibayar, semua anak. Notis kekal walau anak mana pun dipilih
            'yuranBelum' => fn () => $user?->role === \App\Models\User::ROLE_USER
                ? app(\App\Services\YuranBulanan::class)->tertunggakBulanIni($user)
                : [],
            // Kunci awam notification app (ibu bapa, dan onboarding sebelum login). Null = tidak dipakai
            'kunciPush' => fn () => ! $user || $user->role === \App\Models\User::ROLE_USER ? (config('push.awam') ?: null) : null,
            // Mesej sekali papar (selepas redirect)
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'pautanAkaun' => fn () => $request->session()->get('pautanAkaun'),
            ],
        ];
    }
}
