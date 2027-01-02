<?php

namespace App\Models;

use App\Services\KelasAkanDatang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PeringatanKelas extends Model
{
    protected $table = 'peringatan_kelas';

    protected $fillable = ['kelas', 'topik', 'tarikh', 'masa', 'nota', 'gambar', 'hantar_pada', 'dihantar_pada'];

    protected $casts = ['tarikh' => 'date', 'dihantar_pada' => 'datetime', 'hantar_pada' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(fn (self $p) => $p->kod ??= Str::random(10));
    }

    /** Rekod lama mungkin tiada am/pm ("11.15"), jadi belum boleh dihantar. */
    public function masaLengkap(): bool
    {
        return KelasAkanDatang::waktu($this->masa) !== [];
    }

    /** Contoh: "Khamis, 7 Januari 2027" */
    public function tarikhPenuh(): string
    {
        return $this->tarikh->locale('ms')->translatedFormat('l, j F Y');
    }

    public function pautan(): string
    {
        return route('peringatan.papar', $this->kod);
    }

    /** ?v berubah bila peringatan diubah, supaya WhatsApp tidak guna gambar lama. */
    public function pautanBanner(): string
    {
        return route('peringatan.banner', ['kod' => $this->kod, 'v' => $this->updated_at->timestamp]);
    }
}
