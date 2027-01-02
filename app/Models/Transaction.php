<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    /** Bil RM0 bermula begini = akaun dibuka admin, pendaftaran belum dibayar langsung. */
    public const AWALAN_HUTANG = 'BAKI-';

    protected $fillable = [
        'user_id',
        'daftar_id',
        'type',
        'bulan',
        'tahun',
        'kelas',
        'jumlah',
        'bill_code',
        'status',
        'tarikh',
        'harga_kelas',
      
    ];

    protected $casts = [
        'tarikh' => 'datetime',
    ];

    /** Contoh: AT-2026-00012 */
    public function nomborResit(): string
    {
        return sprintf('AT-%s-%05d', ($this->tarikh ?? $this->created_at)->year, $this->id);
    }

    /** Contoh: "Yuran Januari 2027" */
    public function keterangan(): string
    {
        return match ($this->type) {
            'monthly' => trim("Yuran {$this->bulan} {$this->tahun}"),
            'registration' => 'Pendaftaran',
            'module' => 'Buku & Modul',
            default => 'Lain-lain',
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function daftar(): BelongsTo
    {
        return $this->belongsTo(Daftar::class);
    }
}
