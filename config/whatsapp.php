<?php

// WhatsApp Cloud API (Meta). Rujuk App\Services\WhatsappResit
return [

    'token' => env('WHATSAPP_TOKEN', ''),
    'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID', ''),
    'versi' => env('WHATSAPP_API_VERSION', 'v23.0'),

    // Nama dan bahasa template mesti sama dengan yang diluluskan Meta
    'template_resit' => env('WHATSAPP_TEMPLATE_RESIT', 'resit_bayaran'),
    'bahasa' => env('WHATSAPP_TEMPLATE_BAHASA', 'ms'),

];
