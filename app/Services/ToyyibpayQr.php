<?php

namespace App\Services;

use Tarsoft\Toyyibpay\Toyyibpay;

/**
 * Package tarsoft/toyyibpay tidak menghantar setting DuitNow QR.
 * Kelas ini menambahnya pada setiap bil. Rujukan: https://toyyibpay.com/apireference/
 */
class ToyyibpayQr extends Toyyibpay
{
    public function post($url, $config)
    {
        if (str_ends_with($url, '/createBill')) {
            $config['form_params'] = array_merge($config['form_params'], $this->tetapanCaj());
        }

        return parent::post($url, $config);
    }

    /** Caj transaksi ditanggung pusat tuisyen, bukan ibu bapa. */
    private function tetapanCaj(): array
    {
        $tetapan = ['billChargeToCustomer' => '']; // FPX: kosong = pemilik bil

        if (config('toyyibpay.duitnow_qr')) {
            $tetapan['enableDuitNowQR'] = 1;
            $tetapan['chargeDuitNowQR'] = 0; // QR: 0 = pemilik bil, 1 = pelanggan
        }

        return $tetapan;
    }
}
