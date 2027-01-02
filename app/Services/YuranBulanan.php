<?php

namespace App\Services;

use App\Models\Kelas;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Semua kiraan yuran bulanan ada di sini:
 * dashboard, popup dan halaman bayaran guna kiraan yang sama.
 */
class YuranBulanan
{
    public const BULAN = [
        'Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun',
        'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember',
    ];

    /** Yuran ikut nama kelas, dibaca sekali sahaja. */
    private ?Collection $yuranKelas = null;

    /**
     * Anak-anak bawah satu akaun ibu bapa, dengan yuran kelas masing-masing.
     */
    public function senaraiAnak(User $user): Collection
    {
        return Transaction::with('daftar.pelajar')
            ->where('user_id', $user->id)
            ->where('type', 'registration')
            ->where('status', 'success')
            ->oldest()
            ->get()
            ->filter(fn (Transaction $pendaftaran) => $pendaftaran->daftar !== null)
            ->unique('daftar_id')
            // Ikut kedudukan pilihan ibu bapa; belum ditetapkan = ikut siapa daftar dahulu
            ->sortBy(fn (Transaction $pendaftaran) => $pendaftaran->daftar->susunan ?? PHP_INT_MAX)
            ->map(fn (Transaction $pendaftaran) => $this->maklumatAnak($pendaftaran))
            ->values();
    }

    /**
     * Baki bayaran pendaftaran yang wajib dijelaskan. $sehinggaResit = baki pada masa resit itu.
     */
    public function bakiPendaftaran(int $daftarId, ?int $sehinggaResit = null): float
    {
        $bayaran = Transaction::where('daftar_id', $daftarId)->where('type', 'registration')->where('status', 'success');
        $pertama = (clone $bayaran)->orderBy('id')->first();

        // RM0 = pelajar sedia ada (tiada hutang), kecuali admin tandakan "perlu bayar"
        if (! $pertama || ($pertama->jumlah <= 0 && ! str_starts_with($pertama->bill_code, Transaction::AWALAN_HUTANG))) {
            return 0;
        }

        if ($sehinggaResit) {
            $bayaran->where('id', '<=', $sehinggaResit);
        }

        return round(max(0, (float) $pertama->harga_kelas - (float) $bayaran->sum('jumlah')), 2);
    }

    /**
     * Status satu bulan bagi seorang anak: yuran, jumlah dibayar dan baki.
     */
    public function semak(array $anak, string $bulan, int $tahun): array
    {
        $dibayar = (float) Transaction::where('daftar_id', $anak['daftar_id'])
            ->where('type', 'monthly')
            ->where('status', 'success')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->sum('jumlah');

        return $this->kira($anak, $bulan, $tahun, $dibayar);
    }

    private function kira(array $anak, string $bulan, int $tahun, float $dibayar): array
    {
        // Bayaran pendaftaran pelajar baru sudah termasuk yuran bulan pertama
        if ($this->termasukDalamPendaftaran($anak, $bulan, $tahun)) {
            $dibayar = max($dibayar, $anak['yuran']);
        }

        // Selepas bulan terakhir, tiada lagi yang perlu dibayar
        $tutup = $this->selepasBerhenti($anak, $bulan, $tahun);
        $baki = $tutup ? 0.0 : round(max(0, $anak['yuran'] - $dibayar), 2);

        return [
            'daftar_id' => $anak['daftar_id'],
            'nama' => $anak['nama'],
            'kelas' => $anak['kelas'],
            'bulan' => $bulan,
            'tahun' => $tahun,
            'yuran' => $anak['yuran'],
            'dibayar' => $dibayar,
            'baki' => $baki,
            'tutup' => $tutup,
            // Boleh bayar separuh dahulu, tetapi tidak kurang daripada itu
            'minimum' => min($baki, round($anak['yuran'] / 2, 2)),
        ];
    }

    /**
     * Status bulan ini bagi satu pendaftaran. Null jika pendaftaran belum selesai.
     */
    public function semakBulanIni(int $daftarId): ?array
    {
        $pendaftaran = Transaction::with('daftar.pelajar')
            ->where('daftar_id', $daftarId)
            ->where('type', 'registration')
            ->where('status', 'success')
            ->oldest()
            ->first();

        if (! $pendaftaran?->daftar) {
            return null;
        }

        return $this->semak($this->maklumatAnak($pendaftaran), self::BULAN[now()->month - 1], now()->year);
    }

    /**
     * Status bulan ini bagi semua pelajar (dashboard admin).
     * Bayaran diambil sekali gus supaya laju walaupun pelajar ramai.
     */
    public function semuaBulanIni(): Collection
    {
        $bulan = self::BULAN[now()->month - 1];
        $tahun = now()->year;

        $dibayar = Transaction::where('type', 'monthly')
            ->where('status', 'success')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->groupBy('daftar_id')
            ->selectRaw('daftar_id, SUM(jumlah) as jumlah')
            ->pluck('jumlah', 'daftar_id');

        return Transaction::with('daftar.pelajar')
            ->where('type', 'registration')
            ->where('status', 'success')
            ->oldest()
            ->get()
            ->filter(fn (Transaction $pendaftaran) => $pendaftaran->daftar !== null)
            ->unique('daftar_id')
            ->map(fn (Transaction $pendaftaran) => $this->maklumatAnak($pendaftaran))
            ->filter(fn (array $anak) => $anak['yuran'] > 0)
            ->map(fn (array $anak) => $this->kira($anak, $bulan, $tahun, (float) ($dibayar[$anak['daftar_id']] ?? 0)))
            ->values();
    }

    /**
     * Yuran bulan ini yang belum habis dibayar (untuk popup di dashboard).
     */
    public function tertunggakBulanIni(User $user): array
    {
        $bulan = self::BULAN[now()->month - 1];
        $tahun = now()->year;

        return $this->senaraiAnak($user)
            ->map(fn (array $anak) => $this->semak($anak, $bulan, $tahun))
            ->filter(fn (array $status) => $status['baki'] > 0)
            ->values()
            ->all();
    }

    /**
     * Status 12 bulan: ['Januari' => 'dibayar', 'Februari' => 'separa', 'Mac' => 'belum', ...]
     * 'tiada' = bulan sebelum anak itu mendaftar.
     */
    public function statusSetahun(array $anak, int $tahun): array
    {
        $bulanDaftar = $anak['tarikh_daftar']->copy()->startOfMonth();
        $status = [];

        foreach (self::BULAN as $indeks => $bulan) {
            $semakan = $this->semak($anak, $bulan, $tahun);
            $sebelumDaftar = Carbon::create($tahun, $indeks + 1, 1)->lt($bulanDaftar);

            $status[$bulan] = match (true) {
                $semakan['dibayar'] > 0 && $semakan['baki'] <= 0 => 'dibayar',
                $semakan['dibayar'] > 0 => 'separa',
                $sebelumDaftar, $semakan['tutup'] => 'tiada',
                default => 'belum',
            };
        }

        return $status;
    }

    private function maklumatAnak(Transaction $pendaftaran): array
    {
        $daftar = $pendaftaran->daftar;
        $kelas = $daftar->pelajar?->kelas ?? $daftar->kelas;

        return [
            'daftar_id' => $daftar->id,
            'pelajar_id' => $daftar->pelajar?->id,
            'nama' => $daftar->pelajar?->nama ?? $daftar->student_name,
            'kelas' => $kelas,
            'yuran' => $this->yuranKelas($kelas) * $this->bilanganSubjek($kelas, $daftar->subjek),
            'telefon' => $daftar->guardian_mobile,
            'tarikh_daftar' => $pendaftaran->tarikh ?? $pendaftaran->created_at,
            'berhenti_pada' => $daftar->berhenti_pada,
            // RM30 pendaftaran sahaja tidak termasuk yuran bulan pertama.
            // Ikut harga penuh: bayaran sebahagian dikutip sebagai baki pendaftaran, bukan yuran bulan itu
            'termasuk_bulan_pertama' => ($pendaftaran->jumlah > 0 || str_starts_with($pendaftaran->bill_code, Transaction::AWALAN_HUTANG))
                && ($pendaftaran->harga_kelas ?: $pendaftaran->jumlah) > $this->yuranPendaftaran($pendaftaran->kelas),
        ];
    }

    /**
     * Yuran daripada Senarai Kelas (admin). Jika tiada, guna config/pakej.php.
     */
    private function yuranKelas(string $kelas): float
    {
        $this->yuranKelas ??= Kelas::pluck('yuran_bulanan', 'nama');
        $yuran = (float) ($this->yuranKelas[$kelas] ?? 0);

        if ($yuran > 0) {
            return $yuran;
        }

        $pakej = collect([...config('pakej.kelas'), config('pakej.ujian')])->firstWhere('nama', $kelas);

        return (float) ($pakej['yuran'] ?? 0);
    }

    /** Kelas berharga ikut subjek: darab bilangan subjek. Rekod tanpa subjek kekal 2 (RM100, harga asal). */
    private function bilanganSubjek(string $kelas, ?string $subjek): int
    {
        if (! isset(collect(config('pakej.kelas'))->firstWhere('nama', $kelas)['harga_subjek'])) {
            return 1;
        }

        return count(array_filter(array_map('trim', explode(',', (string) $subjek)))) ?: 2;
    }

    private function yuranPendaftaran(?string $kelas): float
    {
        return (float) (collect(config('pakej.kelas'))->firstWhere('nama', $kelas)['pendaftaran'] ?? 0);
    }

    private function selepasBerhenti(array $anak, string $bulan, int $tahun): bool
    {
        $berhenti = $anak['berhenti_pada'] ?? null;

        return $berhenti !== null
            && Carbon::create($tahun, array_search($bulan, self::BULAN, true) + 1, 1)->gt($berhenti->copy()->startOfMonth());
    }

    private function termasukDalamPendaftaran(array $anak, string $bulan, int $tahun): bool
    {
        $tarikh = $anak['tarikh_daftar'];

        return $anak['termasuk_bulan_pertama']
            && $tarikh->year === $tahun
            && self::BULAN[$tarikh->month - 1] === $bulan;
    }
}
