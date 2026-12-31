<?php

namespace App\Services;

use App\Models\LanggananPush;
use Illuminate\Support\Collection;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;
use RuntimeException;

/** Hantar notification ke telefon yang sudah menghidupkannya. Tetapan: config/push.php */
class PushAuto
{
    private ?WebPush $pelanggan = null;

    public static function aktif(): bool
    {
        return filled(config('push.awam')) && filled(config('push.rahsia'));
    }

    /**
     * @param  Collection<LanggananPush>  $telefon
     * @param  array  $mesej  tajuk, isi, pautan, gambar, tag
     */
    public function hantar(Collection $telefon, array $mesej): void
    {
        $this->pelanggan ??= new WebPush(['VAPID' => [
            'subject' => config('app.url'),
            'publicKey' => config('push.awam'),
            'privateKey' => config('push.rahsia'),
        ]], ['TTL' => 86400, 'urgency' => 'high'], 15);

        foreach ($telefon as $t) {
            $this->pelanggan->queueNotification(
                Subscription::create(['endpoint' => $t->endpoint, 'keys' => ['p256dh' => $t->p256dh, 'auth' => $t->auth], 'contentEncoding' => 'aes128gcm']),
                json_encode($mesej, JSON_UNESCAPED_UNICODE),
            );
        }

        $sampai = 0;
        $ralat = '';

        foreach ($this->pelanggan->flush() as $laporan) {
            if ($laporan->isSuccess()) {
                $sampai++;
            } elseif ($laporan->isSubscriptionExpired()) {
                // App dibuang atau notification dimatikan
                LanggananPush::where('cop', LanggananPush::cop($laporan->getEndpoint()))->delete();
            } else {
                $ralat = $laporan->getReason();
            }
        }

        // Satu telefon dapat sudah memadai
        if ($sampai === 0) {
            throw $ralat ? new RuntimeException($ralat) : new TiadaAlamat('Notification sudah dimatikan di telefon');
        }
    }
}
