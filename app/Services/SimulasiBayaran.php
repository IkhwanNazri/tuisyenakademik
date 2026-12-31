<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Pengganti Toyyibpay semasa test di laptop: tiada bil sebenar, tiada duit sebenar.
 * Hidupkan dengan TOYYIBPAY_SIMULASI=true dalam .env.
 */
class SimulasiBayaran
{
    public const AWALAN = 'SIM-';

    /**
     * Tiga syarat, supaya tidak hidup di hosting walaupun .env laptop tersalin ke sana.
     */
    public static function aktif(): bool
    {
        $alamat = request()->getHost();
        $laptop = in_array($alamat, ['localhost', '127.0.0.1'], true) || str_ends_with($alamat, '.test');

        return config('toyyibpay.simulasi') === true && app()->isLocal() && $laptop;
    }

    /** Bentuk jawapan sama dengan Toyyibpay sebenar. */
    public function createBill($kategori, $bil): array
    {
        return [(object) ['BillCode' => self::AWALAN.Str::upper(Str::random(8))]];
    }

    public function billPaymentLink($kodBil): string
    {
        return route('simulasi.papar', $kodBil);
    }

    public static function tandaBerjaya(string $kodBil): void
    {
        Cache::put("simulasi-bayaran:{$kodBil}", true, now()->addHour());
    }

    public static function sudahBayar(string $kodBil): bool
    {
        return Cache::has("simulasi-bayaran:{$kodBil}");
    }
}
