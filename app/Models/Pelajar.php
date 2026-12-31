<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pelajar extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'kelas',
        'darjah',
        'daftar_id',
        'kelas_id',
    ];

    public function daftar(): BelongsTo
    {
        return $this->belongsTo(Daftar::class);
    }

    public function kelas_obj(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'daftar_id', 'daftar_id');
    }
}