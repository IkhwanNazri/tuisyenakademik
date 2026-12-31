<?php

namespace App\Providers;

use App\Services\SimulasiBayaran;
use App\Services\ToyyibpayQr;
use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;
use Tarsoft\Toyyibpay\ToyyibpayFacade;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Ganti kelas package dengan versi yang menyokong DuitNow QR
        $this->app->singleton('Toyyibpay', fn () => new ToyyibpayQr(
            config('toyyibpay.sandbox'),
            config('toyyibpay.client_secret'),
            config('toyyibpay.redirect_uri'),
            new Client,
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Test di laptop: semua bil pergi ke page simulasi, bukan Toyyibpay
        if (SimulasiBayaran::aktif()) {
            ToyyibpayFacade::swap(new SimulasiBayaran);
        }

        Password::defaults(function () {
            return Password::min(config('pusat.password_minimum'));
        });
    }
}
