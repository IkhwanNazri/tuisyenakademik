<?php

namespace App\Http\Controllers;

use App\Models\Daftar;
use App\Models\Event;
use App\Models\Kelas;
use App\Models\Pelajar;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    private const BULAN = [
        'Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun',
        'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember',
    ];

    /**
     * Dashboard ibu bapa / pelajar (role: user).
     */
    public function user(Request $request): Response
    {
        $user = $request->user();

        // Pendaftaran pertama user ini -> cari pelajar & kelasnya
        $pendaftaran = Transaction::where('user_id', $user->id)
            ->where('type', 'registration')
            ->latest()
            ->first();

        $pelajar = $pendaftaran
            ? Pelajar::where('daftar_id', $pendaftaran->daftar_id)->first()
            : null;

        $jumlahBayaran = Transaction::where('user_id', $user->id)
            ->where('status', 'success')
            ->sum('jumlah');

        return Inertia::render('Dashboard/User', [
            'pelajar' => $pelajar?->only(['id', 'nama', 'kelas']),
            'jumlahBayaran' => (float) $jumlahBayaran,
            'statusBulanan' => $this->statusBulanan($user->id),
            'acara' => Event::orderBy('start')->take(5)->get(['title', 'start', 'end', 'color']),
        ]);
    }

    /**
     * Dashboard pentadbir (role: admin & superadmin).
     */
    public function admin(): Response
    {
        return Inertia::render('Dashboard/Admin', [
            'statistik' => [
                'pelajar' => Pelajar::count(),
                'kelas' => Kelas::count(),
                'pengguna' => User::where('role', User::ROLE_USER)->count(),
                'menungguBayaran' => Daftar::where('status', '!=', 'paid')->count(),
                'jumlahBayaran' => (float) Transaction::where('status', 'success')->sum('jumlah'),
            ],
            'transaksiTerkini' => Transaction::latest()->take(8)
                ->get(['id', 'type', 'bulan', 'jumlah', 'status', 'created_at']),
        ]);
    }

    /**
     * Jumlah dibayar setiap bulan: ['Januari' => 50, 'Februari' => 0, ...]
     */
    private function statusBulanan(int $userId): array
    {
        $status = [];

        foreach (self::BULAN as $bulan) {
            $status[$bulan] = (float) Transaction::where('user_id', $userId)
                ->where('status', 'success')
                ->where('type', 'monthly')
                ->where('bulan', $bulan)
                ->sum('jumlah');
        }

        return $status;
    }
}
