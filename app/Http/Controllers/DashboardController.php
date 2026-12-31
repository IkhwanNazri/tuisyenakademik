<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Kehadiran;
use App\Models\Transaction;
use App\Services\KalendarKelas;
use App\Services\KelasAkanDatang;
use App\Services\PapanAdmin;
use App\Services\Prestasi;
use App\Services\YuranBulanan;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Dashboard ibu bapa (role: user). Satu akaun boleh ada beberapa orang anak.
     */
    public function user(Request $request, YuranBulanan $yuran, KalendarKelas $kalendar, KelasAkanDatang $akanDatang): Response
    {
        $user = $request->user();
        $tahun = now()->year;
        $bulan = YuranBulanan::BULAN[now()->month - 1];
        $anak = $yuran->senaraiAnak($user);

        return Inertia::render('Dashboard/User', [
            'anak' => $anak->map(fn (array $a) => [
                'daftar_id' => $a['daftar_id'],
                'pelajar_id' => $a['pelajar_id'],
                'nama' => $a['nama'],
                'kelas' => $a['kelas'],
                'statusBulanan' => $yuran->statusSetahun($a, $tahun),
                'yuran' => collect($yuran->semak($a, $bulan, $tahun))->only('dibayar', 'baki'),
                'kehadiran' => $this->kehadiranBulanIni($a, $kalendar),
                'kelasAkanDatang' => $akanDatang->untuk($a['kelas']),
            ]),
            'tahun' => $tahun,
            'jumlahBayaran' => (float) Transaction::where('user_id', $user->id)->where('status', 'success')->sum('jumlah'),
            'yuranTertunggak' => $yuran->tertunggakBulanIni($user),
            // ID session bertukar setiap kali login, jadi popup keluar semula
            'kunciPopup' => sha1($request->session()->getId()),
            'kalendar' => $kalendar->acara($anak->pluck('kelas')->unique()->all()),
            'transaksi' => $this->transaksiTerkini($user->id),
            'banner' => Banner::where('aktif', true)->orderBy('susunan')->latest('id')->get()->map(fn (Banner $b) => [
                ...$b->only(['id', 'label', 'tajuk', 'teks', 'pautan']),
                'gambar' => $b->urlGambar(),
            ]),
        ]);
    }

    /** Prestasi setiap anak: markah, kedudukan, kehadiran dan lencana. */
    public function prestasi(Request $request, YuranBulanan $yuran, Prestasi $prestasi): Response
    {
        return Inertia::render('Prestasi/Index', [
            'anak' => $yuran->senaraiAnak($request->user())
                ->whereNotNull('pelajar_id')
                ->map(fn (array $a) => [
                    'daftar_id' => $a['daftar_id'],
                    'pelajar_id' => $a['pelajar_id'],
                    'nama' => $a['nama'],
                    'kelas' => $a['kelas'],
                    'prestasi' => $prestasi->untuk($a),
                ])
                ->values(),
        ]);
    }

    /** Jadual kelas semua anak. */
    public function jadual(Request $request, YuranBulanan $yuran, KalendarKelas $kalendar): Response
    {
        $anak = $yuran->senaraiAnak($request->user());
        $pakej = collect(config('pakej.kelas'))->keyBy('nama');

        return Inertia::render('Jadual/Index', [
            'anak' => $anak->map(fn (array $a) => [
                'daftar_id' => $a['daftar_id'],
                'nama' => $a['nama'],
                'kelas' => $a['kelas'],
                'hari' => implode(' & ', $pakej[$a['kelas']]['hari'] ?? []),
                'masa' => $pakej[$a['kelas']]['masa'] ?? '',
            ]),
            'kalendar' => $kalendar->acara($anak->pluck('kelas')->unique()->all()),
        ]);
    }

    private function kehadiranBulanIni(array $anak, KalendarKelas $kalendar): array
    {
        $hadir = Kehadiran::where('pelajar_id', $anak['pelajar_id'])
            ->whereDate('tarikh', '>=', now()->startOfMonth())
            ->orderByDesc('tarikh')
            ->get();

        // Kelas sebelum anak ini mendaftar tidak dikira
        $mula = max(now()->startOfMonth()->toDateString(), $anak['tarikh_daftar']->toDateString());

        return [
            'hadir' => $hadir->count(),
            // Kelas ganti tiada dalam jadual, jadi hadir boleh melebihi jadual
            'kelas' => max($hadir->count(), $kalendar->bilanganKelas($anak['kelas'], $mula, now()->toDateString())),
            'terkini' => $hadir->take(3)->map(fn (Kehadiran $k) => [
                'tarikh' => substr($k->tarikh, 0, 10),
                'masa' => substr($k->masa, 0, 5),
            ])->values(),
        ];
    }

    private function transaksiTerkini(int $userId): Collection
    {
        return Transaction::with('daftar:id,student_name')
            ->where('user_id', $userId)
            ->where('jumlah', '>', 0)
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (Transaction $t) => [
                ...$t->only(['id', 'type', 'status', 'bill_code']),
                'pelajar' => $t->daftar?->student_name ?? '',
                'jumlah' => (float) $t->jumlah,
                'keterangan' => $t->keterangan(),
                'tarikh' => $t->created_at->toIso8601String(),
            ]);
    }

    /**
     * Dashboard pentadbir (role: admin & superadmin).
     */
    public function admin(PapanAdmin $papan): Response
    {
        return Inertia::render('Dashboard/Admin', ['papan' => $papan->data()]);
    }
}
