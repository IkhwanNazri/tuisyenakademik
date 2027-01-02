<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Peringatan kelas yang dijadualkan admin (/panel/peringatan). Perlukan cron `php artisan schedule:run` setiap minit.
Artisan::command('peringatan:hantar', function (\App\Services\HantarPeringatan $penghantar) {
    \App\Models\PeringatanKelas::whereNull('dihantar_pada')
        ->where('hantar_pada', '<=', now())
        ->whereDate('tarikh', '>=', now())
        ->get()
        ->filter->masaLengkap()
        ->each(function ($p) use ($penghantar) {
            \App\Models\PeringatanKelas::withoutTimestamps(fn () => $p->update(['dihantar_pada' => now()]));
            $this->info("{$p->kelas}: {$penghantar->kelas($p)} mesej");
        });
})->purpose('Hantar peringatan kelas yang sudah sampai masanya')->everyMinute()->withoutOverlapping();
