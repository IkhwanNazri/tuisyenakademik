<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $fillable = ['nama', 'tingkatan', 'harga_pendaftaran', 'yuran_bulanan', 'guru_id'];

    /** Nama semua kelas: pakej pendaftaran (config/pakej.php) dan kelas yang ditambah admin. */
    public static function semuaNama(): array
    {
        return collect(config('pakej.kelas'))
            ->pluck('nama')
            ->merge(self::orderBy('nama')->pluck('nama'))
            ->unique()
            ->values()
            ->all();
    }

    public function pelajars()
    {
        return $this->hasMany(Pelajar::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
