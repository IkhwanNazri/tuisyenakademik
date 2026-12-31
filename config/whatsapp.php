<?php

/*
| WhatsApp automatik melalui Cloud API rasmi Meta. Rujuk App\Services\WasapAuto.
| Tanpa token: email tetap dihantar automatik, dan WhatsApp guna link wa.me seperti biasa.
|
| Dua template perlu diluluskan di WhatsApp Manager (kategori Utility, bahasa Malay):
|
| 1. peringatan_kelas, header jenis IMAGE
|    Salam {{1}}. Peringatan kelas untuk {{2}}.
|    *{{3}}*
|    {{4}}
|    {{5}}
|    Nota: {{6}}
|    Maklumat kelas: {{7}}
|    Pusat Tuisyen Akademik Terbilang
|    (penjaga, pelajar, kelas dan topik, tarikh, masa, nota, link)
|
| 2. peringatan_yuran, tanpa header
|    Salam {{1}}. Yuran {{2}} untuk {{3}} masih berbaki RM {{4}}.
|    Boleh bayar di sini: {{5}}
|    Abaikan mesej ini jika sudah bayar. Terima kasih. Pusat Tuisyen Akademik Terbilang
|    (penjaga, bulan, pelajar, baki, link)
*/
return [

    'token' => env('WHATSAPP_TOKEN', ''),
    'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID', ''),
    'versi' => env('WHATSAPP_API_VERSION', 'v26.0'),

    // Nama dan bahasa mesti sama dengan yang diluluskan Meta
    'template_kelas' => env('WHATSAPP_TEMPLATE_KELAS', 'peringatan_kelas'),
    'template_yuran' => env('WHATSAPP_TEMPLATE_YURAN', 'peringatan_yuran'),
    'bahasa' => env('WHATSAPP_TEMPLATE_BAHASA', 'ms'),

];
