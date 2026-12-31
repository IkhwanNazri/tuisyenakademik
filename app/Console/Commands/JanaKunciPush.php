<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Minishlink\WebPush\VAPID;

class JanaKunciPush extends Command
{
    protected $signature = 'push:kunci';

    protected $description = 'Jana kunci notification app untuk disalin ke .env (sekali sahaja)';

    public function handle(): int
    {
        if (config('push.awam')) {
            $this->warn('Kunci sudah ada. Jika ditukar, semua ibu bapa perlu hidupkan notification semula.');
        }

        $kunci = VAPID::createVapidKeys();
        $this->line("VAPID_PUBLIC_KEY={$kunci['publicKey']}");
        $this->line("VAPID_PRIVATE_KEY={$kunci['privateKey']}");

        return self::SUCCESS;
    }
}
