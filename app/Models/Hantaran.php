<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Satu email atau satu WhatsApp peringatan kepada seorang ibu bapa. */
class Hantaran extends Model
{
    public const MENUNGGU = 'menunggu';

    public const DIHANTAR = 'dihantar';

    public const GAGAL = 'gagal';

    protected $fillable = ['jenis', 'rujukan', 'daftar_id', 'saluran', 'status', 'ralat'];

    public function daftar(): BelongsTo
    {
        return $this->belongsTo(Daftar::class);
    }

    public function scopeUntuk(Builder $q, string $jenis, string $rujukan): void
    {
        $q->where('jenis', $jenis)->where('rujukan', $rujukan);
    }

    /** Sudah sampai, atau sedang dihantar. "Menunggu" lebih 10 minit = proses terhenti, boleh cuba semula. */
    public function selesaiAtauBerjalan(): bool
    {
        return $this->status === self::DIHANTAR
            || ($this->status === self::MENUNGGU && $this->updated_at->gt(now()->subMinutes(10)));
    }
}
