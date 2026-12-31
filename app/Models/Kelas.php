<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $fillable = ['nama', 'tingkatan', 'harga_pendaftaran', 'yuran_bulanan', 'guru_id'];

    public function pelajars()
    {
        return $this->hasMany(Pelajar::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
