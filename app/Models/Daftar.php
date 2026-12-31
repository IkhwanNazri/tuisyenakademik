<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Daftar extends Model
{
    protected $fillable = [
        // 1.0 Enrollment Information
        
        // 2.0 Student Details
        'student_name', 'mykid', 'gender' ,'kelas','jumlah','harga_kelas','alamat','umur',
        // 3.0 Guardian Info
        'guardian_first_name', 'guardian_email',  'guardian_mobile',
        // 4.0 Spouse Info
        'password',
        'status',
        // 6.0 How do you know about us
        // 'how_know',
    ];

    protected $hidden = ['password'];

    // Password sentiasa di-hash sebelum masuk database
    protected $casts = ['password' => 'hashed'];

    /** Pendaftaran yang sudah selesai. Yang belum dibayar tidak dikira supaya ibu bapa boleh cuba semula. */
    public static function mykidSudahDaftar(string $mykid): bool
    {
        return self::selesaiIkutMykid($mykid)->exists();
    }

    /** Pendaftaran selesai bagi MyKid ini, ditaip dengan atau tanpa sengkang. */
    public static function selesaiIkutMykid(string $mykid): Builder
    {
        return self::whereRaw("REPLACE(REPLACE(mykid, '-', ''), ' ', '') = ?", [preg_replace('/\D/', '', $mykid)])
            ->where(fn ($q) => $q->where('status', 'paid')->orWhereHas('pelajar'));
    }

    public function pelajar(): HasOne
    {
        return $this->hasOne(Pelajar::class, 'daftar_id');
    }
}
