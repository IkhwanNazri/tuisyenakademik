<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Daftar extends Model
{
    protected $fillable = [
        // 1.0 Enrollment Information
        
        // 2.0 Student Details
        'student_name', 'mykid', 'gender' ,'kelas','tingkatan','subjek','jumlah','harga_kelas','alamat','umur',
        // 3.0 Guardian Info
        'guardian_first_name', 'guardian_ic', 'guardian_email',  'guardian_mobile',
        // 4.0 Spouse Info
        'password',
        'status',
        'berhenti_pada',
        // 6.0 How do you know about us
        // 'how_know',
    ];

    protected $hidden = ['password'];

    // Password sentiasa di-hash sebelum masuk database
    protected $casts = ['password' => 'hashed', 'berhenti_pada' => 'date'];

    /** Pendaftaran yang sudah selesai. Yang belum dibayar tidak dikira supaya ibu bapa boleh cuba semula. */
    public static function mykidSudahDaftar(string $mykid): bool
    {
        return self::whereRaw("REPLACE(REPLACE(mykid, '-', ''), ' ', '') = ?", [preg_replace('/\D/', '', $mykid)])
            ->where(fn ($q) => $q->where('status', 'paid')->orWhereHas('pelajar'))
            ->exists();
    }

    /** Akaun ibu bapa bagi pendaftaran ini. Ikut transaksi dahulu: email akaun mungkin sudah ditukar. */
    public function akaunIbuBapa(): ?User
    {
        $ibuBapa = fn () => User::where('role', User::ROLE_USER);

        return $ibuBapa()->whereHas('transactions', fn ($q) => $q->where('daftar_id', $this->id))->first()
            ?? $ibuBapa()->where('email', $this->guardian_email)->first();
    }

    public function pelajar(): HasOne
    {
        return $this->hasOne(Pelajar::class, 'daftar_id');
    }

    /**
     * Harga yang menandakan pelajar lama atau baru, ikut kelas.
     * Lama = tanpa yuran pendaftaran (atau pendaftaran sahaja, cara sebelum ini).
     *
     * @return array<string, array{lama: float[], baru: float[]}>
     */
    public static function hargaIkutJenis(): array
    {
        return collect(config('pakej.kelas'))->mapWithKeys(function (array $k) {
            // Kelas ikut subjek ada satu harga bagi setiap bilangan subjek
            $bil = isset($k['harga_subjek']) ? count(array_merge(...array_values($k['jadual']))) : 1;
            $baru = array_map(fn (int $i) => (float) ($k['jumlah'] + $i * ($k['harga_subjek'] ?? 0)), range(0, $bil - 1));

            return [$k['nama'] => [
                'lama' => $k['pendaftaran'] > 0 ? [...array_map(fn (float $h) => $h - $k['pendaftaran'], $baru), (float) $k['pendaftaran']] : [],
                'baru' => $baru,
            ]];
        })->all();
    }

    /** 'lama', 'baru', atau null jika harga diubah sendiri oleh admin. */
    public function jenisPelajar(): ?string
    {
        foreach (self::hargaIkutJenis()[$this->kelas] ?? [] as $jenis => $harga) {
            if (in_array((float) $this->harga_kelas, $harga, true)) {
                return $jenis;
            }
        }

        return null;
    }

    public function scopeJenis($query, string $jenis)
    {
        return $query->where(function ($q) use ($jenis) {
            $q->whereRaw('1 = 0');
            foreach (self::hargaIkutJenis() as $kelas => $harga) {
                if ($harga[$jenis]) {
                    $q->orWhere(fn ($q) => $q->where('kelas', $kelas)->whereIn('harga_kelas', $harga[$jenis]));
                }
            }
        });
    }
}
