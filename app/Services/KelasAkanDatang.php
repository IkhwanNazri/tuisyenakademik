<?php

namespace App\Services;

use App\Models\PeringatanKelas;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/** Kelas seterusnya bagi seorang anak, bersama peringatan yang dihantar admin. */
class KelasAkanDatang
{
    public function __construct(private KalendarKelas $kalendar) {}

    /**
     * @return array|null { kelas, tarikh, masa, topik, nota, diingatkan }
     */
    public function untuk(string $kelas): ?array
    {
        $jadual = collect($this->kalendar->acara([$kelas]))
            ->where('jenis', 'kelas')
            ->map(fn (array $k) => ['kelas' => $kelas, 'tarikh' => $k['tarikh'], 'masa' => $k['sub'], 'topik' => null, 'nota' => null, 'diingatkan' => false]);

        $peringatan = $this->peringatan([$kelas])
            ->map(fn (array $p) => [...$p, 'diingatkan' => true]);

        // Tarikh sama: peringatan menggantikan jadual biasa
        return $peringatan->concat($jadual)
            ->unique('tarikh')
            ->filter(fn (array $k) => ! $this->sudahTamat($k['tarikh'], $k['masa']))
            ->sortBy('tarikh')
            ->first();
    }

    /** Peringatan yang sudah dihantar dan kelasnya belum tamat. */
    public function peringatan(array $kelas): Collection
    {
        return PeringatanKelas::whereIn('kelas', $kelas)
            ->whereNotNull('dihantar_pada')
            ->whereDate('tarikh', '>=', now())
            ->orderBy('tarikh')
            ->get()
            ->map(fn (PeringatanKelas $p) => [
                // Hantar semula = kunci baru, jadi alert keluar semula
                'kunci' => $p->id.'-'.$p->dihantar_pada->timestamp,
                'kelas' => $p->kelas,
                'tarikh' => $p->tarikh->toDateString(),
                'masa' => $p->masa,
                'topik' => $p->topik,
                'nota' => $p->nota,
            ])
            ->toBase();
    }

    private function sudahTamat(string $tarikh, string $masa): bool
    {
        if ($tarikh !== now()->toDateString()) {
            return $tarikh < now()->toDateString();
        }

        $tamat = self::waktu($masa)[1] ?? null;

        return $tamat !== null && now()->gt(Carbon::parse("{$tarikh} {$tamat}"));
    }

    /** "8.00pm - 10.00pm" -> ['20:00', '22:00']. Kosong jika format lain. */
    public static function waktu(string $masa): array
    {
        preg_match_all('/(\d{1,2})[.:](\d{2})\s*([ap]m)/i', $masa, $padanan, PREG_SET_ORDER);

        return array_map(fn (array $p) => Carbon::parse("{$p[1]}:{$p[2]}{$p[3]}")->format('H:i'), $padanan);
    }
}
