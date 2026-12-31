<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
     use HasFactory;

    protected $fillable = [
        'exam_question_id',        // Wajib ada untuk hubungkan dengan Ujian
        'pertanyaan',      // Column yang error tadi minta
        'urutan',
        'poin',
        'pilihan_jawaban', // Column JSON untuk A, B, C, D
    ];

    /**
     * Pastikan Laravel tahu pilihan_jawaban adalah array (JSON)
     */
    protected $casts = [
        'pilihan_jawaban' => 'array',
    ];

    public function exam_question()
    {
        return $this->belongsTo(ExamQuestion::class);
    }
}
