<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Carbon;

/**
 * Jadual kelas mingguan (config/pakej.php) + acara, dalam bentuk yang dibaca KalenderMini.vue.
 */
class KalendarKelas
{
    private const HARI = ['Isnin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Khamis' => 4, 'Jumaat' => 5, 'Sabtu' => 6, 'Ahad' => 7];

    /**
     * Bulan lepas hingga dua bulan akan datang.
     *
     * @param  array|null  $namaKelas  null = semua kelas
     */
    public function acara(?array $namaKelas = null): array
    {
        $mula = now()->startOfMonth()->subMonth();
        $tamat = now()->startOfMonth()->addMonths(3);

        $kelas = collect(config('pakej.kelas'))
            ->when($namaKelas !== null, fn ($senarai) => $senarai->whereIn('nama', $namaKelas))
            ->flatMap(fn (array $k) => $this->tarikhKelas($k, $mula, $tamat));

        $acara = Event::whereBetween('start', [$mula, $tamat])->get()->map(fn (Event $e) => [
            'id' => "acara-{$e->id}",
            'tarikh' => Carbon::parse($e->start)->toDateString(),
            'tajuk' => $e->title,
            'sub' => 'Acara',
            'jenis' => 'acara',
        ]);

        return $kelas->concat($acara)->sortBy('tarikh')->values()->all();
    }

    /** Berapa kali kelas ini diadakan antara dua tarikh (Y-m-d). */
    public function bilanganKelas(string $namaKelas, string $dari, string $hingga): int
    {
        return collect($this->acara([$namaKelas]))
            ->where('jenis', 'kelas')
            ->whereBetween('tarikh', [$dari, $hingga])
            ->count();
    }

    private function tarikhKelas(array $kelas, Carbon $mula, Carbon $tamat): array
    {
        $hariKelas = array_map(fn (string $hari) => self::HARI[$hari], $kelas['hari']);
        $senarai = [];

        for ($tarikh = $mula->copy(); $tarikh->lt($tamat); $tarikh->addDay()) {
            if (! in_array($tarikh->dayOfWeekIso, $hariKelas, true)) {
                continue;
            }

            $senarai[] = [
                'id' => $kelas['nama'].$tarikh->toDateString(),
                'tarikh' => $tarikh->toDateString(),
                'tajuk' => $kelas['nama'],
                'sub' => $kelas['masa'],
                'jenis' => 'kelas',
            ];
        }

        return $senarai;
    }
}
