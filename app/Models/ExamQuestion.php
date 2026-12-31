<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamQuestion extends Model
{
    protected $fillable = [
        'judul',
        'subjek',
        'tingkatan',
        'deskripsi',
        'durasi_menit',
        'passing_grade',
        'is_aktif',
    ];
    // Kalau awak guna JSON untuk options, jangan lupa tambah ni sekali:
   
   
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
