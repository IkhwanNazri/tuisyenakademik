<?php

// Notification app (Web Push). Percuma. Kosong = notification dimatikan. Jana: php artisan push:kunci
return [
    'awam' => env('VAPID_PUBLIC_KEY', ''),
    'rahsia' => env('VAPID_PRIVATE_KEY', ''),

    // Pelayan notification browser yang sah. Alamat lain ditolak supaya server tidak disuruh hubungi tempat lain.
    'pelayan' => ['fcm.googleapis.com', 'push.services.mozilla.com', 'push.apple.com', 'notify.windows.com'],
];
