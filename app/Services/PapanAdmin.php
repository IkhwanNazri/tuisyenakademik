<?php

namespace App\Services;

use App\Models\Daftar;
use App\Models\Kehadiran;
use App\Models\Pelajar;
use App\Models\Transaction;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/** Data dashboard admin. Susunan kad: Pages/Dashboard/Admin.vue. */
class PapanAdmin
{
    public function __construct(private YuranBulanan $yuran, private KalendarKelas $kalendar) {}

    public function data(): array
    {
        $status = $this->yuran->semuaBulanIni();
        $selesai = $status->where('baki', '<=', 0)->count();
        $separuh = $status->where('baki', '>', 0)->where('dibayar', '>', 0)->count();
        $belum = $status->count() - $selesai - $separuh;

        return [
            'statistik' => $this->statistik(),
            'kalendar' => $this->kalendar->acara(),
            'yuran' => ['jumlah' => $status->count(), 'selesai' => $selesai, 'separuh' => $separuh, 'belum' => $belum],
            'transaksi' => $this->transaksiTerkini(),
            'tertunggak' => $status->where('baki', '>', 0)->take(5)->map(fn (array $s) => [
                'nama' => $s['nama'],
                'sub' => 'Baki RM '.number_format($s['baki'], 2),
                'inisial' => $this->inisial($s['nama']),
            ])->values(),
            'peringatan' => $this->peringatan(),
        ];
    }

    private function statistik(): array
    {
        $bulanIni = now()->startOfMonth();
        $pelajarBaru = Pelajar::where('created_at', '>=', $bulanIni)->count();
        $daftarMingguIni = Daftar::where('created_at', '>=', now()->startOfWeek())->count();

        $kutipan = $this->kutipan($bulanIni, now());
        $kutipanLepas = $this->kutipan($bulanIni->copy()->subMonth(), $bulanIni->copy()->subSecond());

        $hadir = Kehadiran::whereDate('tarikh', now())->count();
        $hadirSemalam = Kehadiran::whereDate('tarikh', now()->subDay())->count();

        return [
            [
                'kunci' => 'pelajar', 'tajuk' => 'Jumlah pelajar', 'nilai' => Pelajar::aktif()->count(), 'unit' => 'pelajar', 'href' => '/panel/pelajar',
                'nota' => ['arah' => $pelajarBaru > 0 ? 'naik' : 'sama', 'nilai' => $pelajarBaru, 'teks' => 'baru bulan ini'],
            ],
            [
                'kunci' => 'daftar', 'tajuk' => 'Menunggu bayaran', 'nilai' => $this->menungguBayaran(), 'unit' => 'pendaftaran', 'href' => '/panel/pendaftaran?status=belum',
                'nota' => ['arah' => 'sama', 'nilai' => $daftarMingguIni, 'teks' => 'daftar minggu ini'],
            ],
            [
                'kunci' => 'kutipan', 'tajuk' => 'Kutipan bulan ini', 'nilai' => $kutipan, 'unit' => 'ringgit', 'href' => '/panel/transaksi?status=success',
                'nota' => $this->banding($kutipan, $kutipanLepas, 'dari bulan lepas'),
            ],
            [
                'kunci' => 'hadir', 'tajuk' => 'Hadir hari ini', 'nilai' => $hadir, 'unit' => 'pelajar', 'href' => '/panel/kehadiran?status=hari-ini',
                'nota' => $this->banding($hadir, $hadirSemalam, 'dari semalam'),
            ],
        ];
    }

    private function transaksiTerkini(): array
    {
        return Transaction::with('daftar:id,student_name')->latest()->take(6)->get()
            ->map(fn (Transaction $t) => [
                'id' => $t->id,
                'inisial' => $this->inisial($t->daftar?->student_name ?? '-'),
                'tajuk' => $t->daftar?->student_name ?? 'Tiada nama',
                'sub' => $t->keterangan(),
                'jumlah' => (float) $t->jumlah,
                'status' => match ($t->status) {
                    'success' => ['label' => 'Berjaya', 'nada' => 'jaya'],
                    'failed' => ['label' => 'Gagal', 'nada' => 'bahaya'],
                    default => ['label' => 'Belum bayar', 'nada' => 'amaran'],
                },
                'href' => '/panel/transaksi?cari='.urlencode($t->bill_code),
            ])->all();
    }

    private function peringatan(): ?array
    {
        $bilangan = $this->menungguBayaran();

        if ($bilangan === 0) {
            return null;
        }

        return [
            'tajuk' => "{$bilangan} pendaftaran belum bayar",
            'teks' => 'Semak dan hubungi ibu bapa.',
            'href' => '/panel/pendaftaran?status=belum',
        ];
    }

    private function menungguBayaran(): int
    {
        return Daftar::where('status', '!=', 'paid')->count();
    }

    private function kutipan(Carbon $dari, Carbon $hingga): float
    {
        return (float) Transaction::where('status', 'success')->whereBetween('tarikh', [$dari, $hingga])->sum('jumlah');
    }

    private function banding(float $kini, float $dulu, string $teks): array
    {
        $beza = $kini - $dulu;

        return [
            'arah' => $beza > 0 ? 'naik' : ($beza < 0 ? 'turun' : 'sama'),
            'nilai' => number_format(abs($beza)),
            'teks' => $teks,
        ];
    }

    private function inisial(string $nama): string
    {
        return Str::upper(Str::substr(trim($nama), 0, 1));
    }
}
