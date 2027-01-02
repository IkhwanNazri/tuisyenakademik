<?php

namespace App\Services;

use App\Models\Banner;
use App\Models\Kehadiran;
use App\Models\Pelajar;
use App\Models\User;
use Illuminate\Support\Collection;

/** Data dashboard guru. Hanya kelas yang diajar, tanpa maklumat bayaran. */
class PapanGuru
{
    public function __construct(private KalendarKelas $kalendar, private KelasAkanDatang $akanDatang) {}

    public function data(User $guru): array
    {
        $namaKelas = $guru->kelasDiajar();
        $hadir = $this->hadirHariIni($namaKelas);

        return [
            'kelas' => $this->kelas($namaKelas),
            'kelasAkanDatang' => collect($namaKelas)
                ->map(fn (string $nama) => $this->akanDatang->untuk($nama))
                ->filter()
                ->sortBy(fn (array $k) => $k['tarikh'].' '.(KelasAkanDatang::waktu($k['masa'])[0] ?? ''))
                ->first(),
            'kalendar' => $this->kalendar->acara($namaKelas),
            'jumlahPelajar' => Pelajar::aktif()->whereIn('kelas', $namaKelas)->count(),
            'hadirHariIni' => $hadir,
            'banner' => Banner::untukDashboard(),
        ];
    }

    /** Kelas yang diajar bersama hari, masa dan bilangan pelajar. */
    public function kelas(array $namaKelas): Collection
    {
        $pakej = collect(config('pakej.kelas'))->keyBy('nama');
        $bilangan = Pelajar::aktif()->whereIn('kelas', $namaKelas)->selectRaw('kelas, count(*) as bil')->groupBy('kelas')->pluck('bil', 'kelas');

        return collect($namaKelas)->map(fn (string $nama) => [
            'nama' => $nama,
            'hari' => implode(' & ', $pakej[$nama]['hari'] ?? []),
            'masa' => $pakej[$nama]['masa'] ?? '',
            'bil_pelajar' => (int) ($bilangan[$nama] ?? 0),
        ]);
    }

    /** Pelajar dalam kelas guru ini, dengan kehadiran bulan ini. */
    public function pelajar(array $namaKelas): Collection
    {
        $pelajar = Pelajar::aktif()->whereIn('kelas', $namaKelas)->orderBy('nama')->get(['id', 'nama', 'kelas']);
        $kehadiran = Kehadiran::whereIn('pelajar_id', $pelajar->pluck('id'))
            ->whereDate('tarikh', '>=', now()->startOfMonth())
            ->get()
            ->groupBy('pelajar_id');

        return $pelajar->map(function (Pelajar $p) use ($kehadiran) {
            $rekod = $kehadiran->get($p->id, collect());
            $hariIni = $rekod->first(fn (Kehadiran $k) => substr($k->tarikh, 0, 10) === now()->toDateString());

            return [
                ...$p->only(['id', 'nama', 'kelas']),
                'hadirBulanIni' => $rekod->count(),
                'hadirHariIni' => $hariIni ? substr($hariIni->masa, 0, 5) : null,
            ];
        });
    }

    private function hadirHariIni(array $namaKelas): Collection
    {
        return Kehadiran::with('pelajar:id,nama,kelas')
            ->whereHas('pelajar', fn ($q) => $q->whereIn('kelas', $namaKelas))
            ->whereDate('tarikh', now())
            ->orderByDesc('masa')
            ->get()
            ->map(fn (Kehadiran $k) => [
                'id' => $k->id,
                'nama' => $k->pelajar->nama,
                'kelas' => $k->pelajar->kelas,
                'masa' => substr($k->masa, 0, 5),
            ]);
    }
}
