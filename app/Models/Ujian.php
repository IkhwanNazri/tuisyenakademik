<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Ujian yang dijadualkan. Markah selepas ujian disimpan dalam Markah. */
class Ujian extends Model
{
    protected $fillable = ['kelas', 'nama', 'subjek', 'tarikh', 'masa', 'nota'];

    protected $casts = ['tarikh' => 'date'];
}
