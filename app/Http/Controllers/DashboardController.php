<?php

namespace App\Http\Controllers;

use App\Models\Daftar;
use App\Models\Event;
use App\Models\Kelas;
use App\Models\Pelajar;
use App\Models\Transaction;
use App\Models\User;
use App\Services\YuranBulanan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Dashboard ibu bapa / pelajar (role: user).
     */
    public function user(Request $request, YuranBulanan $yuran): Response
    {
        $user = $request->user();
        $tahun = now()->year;

        $anak = $yuran->senaraiAnak($user)->map(fn (array $anak) => [
            'daftar_id' => $anak['daftar_id'],
            'nama' => $anak['nama'],
            'kelas' => $anak['kelas'],
            'statusBulanan' => $yuran->statusSetahun($anak, $tahun),
        ]);

        return Inertia::render('Dashboard/User', [
            'anak' => $anak,
            'tahun' => $tahun,
            'jumlahBayaran' => (float) Transaction::where('user_id', $user->id)->where('status', 'success')->sum('jumlah'),
            'yuranTertunggak' => $yuran->tertunggakBulanIni($user),
            // ID session bertukar setiap kali login, jadi popup keluar semula
            'kunciPopup' => sha1($request->session()->getId()),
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
}
