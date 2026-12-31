<?php

return [

  'client_secret' => env('TOYYIBPAY_USER_SECRET_KEY', ''),
  'redirect_uri' => env('TOYYIBPAY_REDIRECT_URI', ''),
  'category_code' => env('TOYYIBPAY_CATEGORY_CODE', ''),
  'sandbox' => env('TOYYIBPAY_SANDBOX', true),

];
