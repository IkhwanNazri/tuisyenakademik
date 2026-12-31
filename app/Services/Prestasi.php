<?php

namespace App\Services;

use App\Models\Kehadiran;
use App\Models\Markah;
use App\Models\Pelajar;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Prestasi seorang anak. Markah datang dari admin, kehadiran datang dari imbasan QR.
 * Tiada angka rekaan: jika belum ada data, nilainya null.
 */
class Prestasi
{
    private const TAHAP = [80 => 'Cemerlang', 65 => 'Baik', 50 => 'Memuaskan', 0 => 'Perlu usaha'];

    public function __construct(private KalendarKelas $kalendar) {}

    public function untuk(array $anak): array
    {
        $subjek = $this->markahTerkini([$anak['pelajar_id']])->sortByDesc('markah')->values();
        $purata = $subjek->isEmpty() ? null : (int) round($subjek->avg('markah'));
        $hadir = Kehadiran::where('pelajar_id', $anak['pelajar_id'])->pluck('tarikh')
            ->map(fn (string $t) => substr($t, 0, 10))
            ->unique();
        $streak = $this->streak($anak, $hadir);

        return [
            'purata' => $purata,
            'tahap' => $purata === null ? null : $this->tahap($purata),
            'kedudukan' => $purata === null ? null : $this->kedudukan($anak),
            'streak' => $streak,
            'kelasTerkini' => $this->kelasTerkini($anak, $hadir),
            'jamBulanan' => $this->jamBulanan($anak['kelas'], $hadir),
            'jamBelajar' => round($hadir->count() * $this->jamSatuKelas($anak['kelas']), 1),
            'subjek' => $subjek->map(fn (Markah $m) => $m->only(['subjek', 'markah', 'ujian'])),
            'lencana' => [
                ['kunci' => 'cemerlang', 'nama' => 'Pelajar cemerlang', 'syarat' => 'Purata 80 ke atas', 'dapat' => $purata >= 80],
                ['kunci' => 'konsisten', 'nama' => 'Konsisten hadir', 'syarat' => '4 kelas berturut-turut', 'dapat' => $streak >= 4],
                ['kunci' => 'skor', 'nama' => 'Skor tinggi', 'syarat' => 'Satu subjek 90 ke atas', 'dapat' => $subjek->max('markah') >= 90],
                ['kunci' => 'disiplin', 'nama' => 'Hadir penuh', 'syarat' => 'Semua kelas bulan ini', 'dapat' => $this->hadirPenuh($anak, $hadir)],
            ],
        ];
    }

    /** Markah paling baru bagi setiap pelajar dan subjek. */
    private function markahTerkini(array $pelajarId): Collection
    {
        return Markah::whereIn('pelajar_id', $pelajarId)
            ->orderByDesc('tarikh')
            ->orderByDesc('id')
            ->get()
            ->unique(fn (Markah $m) => $m->pelajar_id.$m->subjek)
            ->values();
    }

    private function kedudukan(array $anak): array
    {
        $rakan = Pelajar::where('kelas', $anak['kelas'])->pluck('id')->push($anak['pelajar_id'])->unique()->all();
        $purata = $this->markahTerkini($rakan)->groupBy('pelajar_id')->map(fn (Collection $m) => $m->avg('markah'));

        return [
            'nombor' => $purata->filter(fn (float $p) => $p > $purata[$anak['pelajar_id']])->count() + 1,
            'daripada' => $purata->count(),
        ];
    }

    /** Kelas dihadiri berturut-turut, dikira dari kelas paling baru. */
    private function streak(array $anak, Collection $hadir): int
    {
        $tarikhKelas = $this->tarikhKelasLepas($anak, $anak['tarikh_daftar']->toDateString());

        // Kelas hari ini mungkin belum bermula, jadi belum dikira terlepas
        if ($tarikhKelas->first() === now()->toDateString() && ! $hadir->contains(now()->toDateString())) {
            $tarikhKelas->shift();
        }

        return $tarikhKelas->takeWhile(fn (string $t) => $hadir->contains($t))->count();
    }

    /** Tujuh kelas untuk jejak kehadiran: paling banyak lima yang lepas, selebihnya akan datang. */
    private function kelasTerkini(array $anak, Collection $hadir): Collection
    {
        $hariIni = now()->toDateString();
        $semua = collect($this->kalendar->acara([$anak['kelas']]))
            ->where('jenis', 'kelas')
            ->pluck('tarikh')
            ->filter(fn (string $t) => $t >= $anak['tarikh_daftar']->toDateString());

        $lepas = $semua->filter(fn (string $t) => $t < $hariIni || $hadir->contains($t))->take(-5);
        $akanDatang = $semua->diff($lepas)->filter(fn (string $t) => $t >= $hariIni)->take(7 - $lepas->count());

        return $lepas->concat($akanDatang)->map(fn (string $t) => [
            'tarikh' => $t,
            'status' => match (true) {
                $hadir->contains($t) => 'hadir',
                $t >= $hariIni => 'akan',
                default => 'tidak',
            },
        ])->values();
    }

    /** Jam belajar enam bulan terakhir, dari yang paling lama. */
    private function jamBulanan(string $kelas, Collection $hadir): Collection
    {
        $jam = $this->jamSatuKelas($kelas);

        return collect(range(5, 0))->map(function (int $lepas) use ($hadir, $jam) {
            $bulan = now()->startOfMonth()->subMonths($lepas)->format('Y-m');

            return [
                'bulan' => $bulan,
                'jam' => round($hadir->filter(fn (string $t) => str_starts_with($t, $bulan))->count() * $jam, 1),
            ];
        });
    }

    private function hadirPenuh(array $anak, Collection $hadir): bool
    {
        $mula = max(now()->startOfMonth()->toDateString(), $anak['tarikh_daftar']->toDateString());
        $tarikhKelas = $this->tarikhKelasLepas($anak, $mula);

        return $tarikhKelas->isNotEmpty() && $tarikhKelas->every(fn (string $t) => $hadir->contains($t));
    }

    /** Tarikh kelas dari yang paling baru. */
    private function tarikhKelasLepas(array $anak, string $dari): Collection
    {
        return collect($this->kalendar->acara([$anak['kelas']]))
            ->where('jenis', 'kelas')
            ->whereBetween('tarikh', [$dari, now()->toDateString()])
            ->pluck('tarikh')
            ->reverse()
            ->values();
    }

    private function jamSatuKelas(string $kelas): float
    {
        $pakej = collect(config('pakej.kelas'))->firstWhere('nama', $kelas);
        $waktu = KelasAkanDatang::waktu($pakej['masa'] ?? '');

        return count($waktu) === 2 ? Carbon::parse($waktu[0])->diffInMinutes(Carbon::parse($waktu[1])) / 60 : 0;
    }

    private function tahap(int $purata): string
    {
        return collect(self::TAHAP)->first(fn (string $nama, int $had) => $purata >= $had);
    }
}
