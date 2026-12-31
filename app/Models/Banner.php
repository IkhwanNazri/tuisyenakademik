<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Banner extends Model
{
    protected $fillable = ['label', 'tajuk', 'teks', 'pautan', 'gambar', 'aktif', 'susunan'];

    protected $casts = ['aktif' => 'boolean', 'susunan' => 'integer'];

    /** Banner aktif ikut susunan, bentuk yang dibaca BannerPromosi.vue. */
    public static function untukDashboard(): Collection
    {
        return self::where('aktif', true)->orderBy('susunan')->latest('id')->get()->map(fn (self $b) => [
            ...$b->only(['id', 'label', 'tajuk', 'teks', 'pautan']),
            'gambar' => $b->urlGambar(),
        ])->toBase();
    }

    /** Laluan relatif: jalan di mana-mana domain. Perlu `php artisan storage:link` sekali. */
    public function urlGambar(): ?string
    {
        return $this->gambar ? "/storage/{$this->gambar}" : null;
    }
}
