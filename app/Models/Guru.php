<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Maklumat guru. Akaun login disimpan dalam users (role: guru). */
class Guru extends Model
{
    protected $fillable = ['user_id', 'nama', 'no_tel', 'emel', 'alamat', 'subjek', 'kelas'];

    protected $casts = [
        'kelas' => 'array', // nama kelas yang diajar
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
