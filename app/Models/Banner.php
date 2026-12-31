<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['label', 'tajuk', 'teks', 'pautan', 'gambar', 'aktif', 'susunan'];

    protected $casts = ['aktif' => 'boolean', 'susunan' => 'integer'];

    /** Laluan relatif: jalan di mana-mana domain. Perlu `php artisan storage:link` sekali. */
    public function urlGambar(): ?string
    {
        return $this->gambar ? "/storage/{$this->gambar}" : null;
    }
}
