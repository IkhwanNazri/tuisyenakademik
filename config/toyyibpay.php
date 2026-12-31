<?php

return [

  'client_secret' => env('TOYYIBPAY_USER_SECRET_KEY', ''),
  'redirect_uri' => env('TOYYIBPAY_REDIRECT_URI', ''),
  'category_code' => env('TOYYIBPAY_CATEGORY_CODE', ''),
  'sandbox' => env('TOYYIBPAY_SANDBOX', true),

  // Pilihan DuitNow QR pada bil. Akaun Toyyibpay mesti sudah aktif QR.
  'duitnow_qr' => env('TOYYIBPAY_DUITNOW_QR', true),

  // Page bayaran palsu untuk test di laptop (rujuk App\Services\SimulasiBayaran)
  'simulasi' => env('TOYYIBPAY_SIMULASI', false),

];
