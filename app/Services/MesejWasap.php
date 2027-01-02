<?php

namespace App\Services;

use App\Models\Daftar;
use App\Models\Pelajar;
use App\Models\PeringatanKelas;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Link wa.me (percuma): admin tekan, WhatsApp terbuka dengan mesej siap ditulis.
 * Admin sendiri yang tekan hantar. Ubah ayat mesej di sini sahaja.
 */
class MesejWasap
{
    private const NAMA_PUSAT = 'Pusat Tuisyen Akademik Terbilang';

    private const SINGKATAN = ['Bahasa Melayu' => 'BM', 'Bahasa Inggeris' => 'BI', 'Matematik' => 'MT', 'Sains' => 'SN', 'Sejarah' => 'SEJ'];

    public function linkPassword(Daftar $daftar, User $user): string
    {
        $pautan = URL::temporarySignedRoute('akaun.password', now()->addDays(7), [
            'user' => $user->id,
            'cop' => sha1($user->password), // link mati sebaik password ditukar
        ]);

        return $this->pautan($daftar->guardian_mobile, [
            "Salam {$user->name}. Akaun ".self::NAMA_PUSAT." untuk {$daftar->student_name} sudah sedia.",
            "Tetapkan password di sini (sah 7 hari):\n{$pautan}",
            $user->ic ? 'Log masuk guna No. IC anda dan password itu.' : "Log masuk guna email {$user->email} dan password itu.",
        ]);
    }

    /** Link borang daftar dengan kad ujian RM1. Admin pilih sendiri penerima di WhatsApp. */
    public function ujianBayaran(): string
    {
        $pautan = url(URL::temporarySignedRoute('daftar.ujian', now()->addDays(7), absolute: false));
        $jumlah = config('pakej.ujian.jumlah');

        return 'https://wa.me/?text='.rawurlencode(implode("\n\n", [
            "Link ujian pendaftaran dan bayaran RM{$jumlah} (sah 7 hari):\n{$pautan}",
            "Pilih \"".config('pakej.ujian.nama')."\" dan isi borang. Ini bayaran sebenar sebanyak RM{$jumlah}.",
            self::NAMA_PUSAT,
        ]));
    }

    /** Info satu kelas untuk disalin ke WhatsApp, dengan link borang yang tunjuk kelas itu sahaja. */
    public function infoKelas(array $kelas): string
    {
        $jadual = collect($kelas['jadual'])
            ->map(fn (array $subjek, string $hari) => "{$hari} : ".implode(' & ', array_map(fn (string $s) => self::SINGKATAN[$s] ?? $s, $subjek)))
            ->implode("\n");
        $nota = isset($kelas['nota_yuran']) ? " ({$kelas['nota_yuran']})" : '';

        $setiap = isset($kelas['harga_subjek']) ? ' setiap subjek' : $nota;

        return implode("\n\n", [
            '_*'.self::NAMA_PUSAT." Tg Karang Sel*_",
            'Info Tuisyen Sesi '.config('pakej.sesi')."\n*".mb_strtoupper($kelas['nama']).'*',
            "📌JADUAL\n{$jadual}\n{$kelas['masa_wasap']}",
            "📌YURAN\na. Pendaftaran : RM{$kelas['pendaftaran']}\nb. Modul/buku : RM{$kelas['modul']}{$nota}\nc. Bulanan : RM{$kelas['yuran']}{$setiap}",
            "📌LOKASI\n".implode("\n", config('pusat.lokasi')),
            "📌DAFTAR DI SINI\n".route('daftar', ['kelas' => Str::slug($kelas['nama'])]),
            'Terima kasih kerana memilih pusat tuisyen kami untuk anak anda👍🏻',
        ]);
    }

    /** Resit untuk bayaran yang berjaya. */
    public function resit(Transaction $transaksi): ?string
    {
        $daftar = $transaksi->daftar;

        if (! $daftar || $transaksi->status !== 'success' || $transaksi->jumlah <= 0) {
            return null;
        }

        $pautan = $this->pautanResit($transaksi);

        return $this->pautan($daftar->guardian_mobile, [
            "Salam {$daftar->guardian_first_name}. Bayaran RM ".number_format($transaksi->jumlah, 2)
                ." untuk {$daftar->student_name} ({$transaksi->keterangan()}) telah diterima. Terima kasih.",
            "Resit (sah 90 hari):\n{$pautan}",
            self::NAMA_PUSAT,
        ]);
    }

    /**
     * Peringatan yuran yang belum habis dibayar.
     *
     * @param  array  $status  hasil YuranBulanan::semak()
     */
    public function peringatan(Daftar $daftar, array $status): string
    {
        return $this->pautan($daftar->guardian_mobile, [
            "Salam {$daftar->guardian_first_name}. Yuran {$status['bulan']} {$status['tahun']} untuk {$status['nama']}"
                .' masih berbaki RM '.number_format($status['baki'], 2).'.',
            "Boleh bayar di sini:\n".route('login'),
            'Abaikan mesej ini jika sudah bayar. Terima kasih. '.self::NAMA_PUSAT,
        ]);
    }

    /**
     * Peringatan kelas. Tanpa $pelajar = mesej umum untuk group WhatsApp kelas.
     * Link di dalamnya memberi thumbnail: WhatsApp ambil banner daripada page itu.
     */
    public function peringatanKelas(PeringatanKelas $peringatan, ?Pelajar $pelajar = null): string
    {
        $sapaan = $pelajar ? "Salam {$pelajar->daftar->guardian_first_name}. Peringatan kelas {$pelajar->nama}." : 'Salam semua. Peringatan kelas.';

        return $this->pautan($pelajar?->daftar->guardian_mobile ?? '', array_filter([
            $sapaan,
            "*{$peringatan->kelas}: {$peringatan->topik}*\n{$peringatan->tarikhPenuh()}\n{$peringatan->masa}",
            $peringatan->nota,
            "Maklumat kelas:\n{$peringatan->pautan()}",
            self::NAMA_PUSAT,
        ]));
    }

    /** Link resit tanpa login, sah 90 hari. */
    public function pautanResit(Transaction $transaksi): string
    {
        return URL::temporarySignedRoute('resit.awam', now()->addDays(90), ['transaction' => $transaksi->id]);
    }

    /** Ibu bapa simpan resit sendiri: WhatsApp terbuka, mereka pilih nama penerima. */
    public function simpanResit(Transaction $transaksi): string
    {
        return 'https://wa.me/?text='.rawurlencode(implode("\n\n", [
            'Resit '.self::NAMA_PUSAT.': '.$transaksi->keterangan().', RM '.number_format($transaksi->jumlah, 2),
            $this->pautanResit($transaksi),
        ]));
    }

    private function pautan(string $telefon, array $perenggan): string
    {
        return 'https://wa.me/'.self::nombor($telefon).'?text='.rawurlencode(implode("\n\n", $perenggan));
    }

    /** 012-345 6789 -> 60123456789 */
    public static function nombor(string $telefon): string
    {
        // Semasa test di laptop, semua mesej pergi ke satu nombor sahaja
        if (app()->isLocal() && config('pusat.wasap_ujian')) {
            $telefon = config('pusat.wasap_ujian');
        }

        return preg_replace('/^0/', '60', preg_replace('/\D/', '', $telefon));
    }
}
