<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Markah extends Model
{
    protected $fillable = ['pelajar_id', 'subjek', 'ujian', 'markah', 'tarikh'];

    protected $casts = ['tarikh' => 'date', 'markah' => 'integer'];

    public function pelajar(): BelongsTo
    {
        return $this->belongsTo(Pelajar::class);
    }
}
