<?php

/* Maklumat pusat tuisyen yang diguna di laman utama dan mesej WhatsApp. */
return [
    'lokasi' => ['Lot 1, Tingkat 1', 'Bangunan Tabung Haji Tg Karang'],

    // Nombor WhatsApp admin (format antarabangsa, tanpa +)
    'telefon_admin' => env('TELEFON_ADMIN', '60194974191'),

    // Semasa test di laptop: semua mesej WhatsApp dihala ke nombor ini. Diabaikan jika APP_ENV bukan local.
    'wasap_ujian' => env('WASAP_UJIAN'),

    // Sama untuk email peringatan. Kosong = pergi ke MAIL_FROM_ADDRESS. Diabaikan jika APP_ENV bukan local.
    'emel_ujian' => env('EMEL_UJIAN'),

    'password_minimum' => (int) env('PASSWORD_MINIMUM', 8),
];
