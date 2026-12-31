<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeringatanKelas extends Model
{
    protected $table = 'peringatan_kelas';

    protected $fillable = ['kelas', 'topik', 'tarikh', 'masa', 'nota', 'dihantar_pada'];

    protected $casts = ['tarikh' => 'date', 'dihantar_pada' => 'datetime'];
}
