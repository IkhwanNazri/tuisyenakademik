<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Hantar resit terus ke WhatsApp ibu bapa selepas bayaran berjaya (Meta Cloud API).
 * Tanpa token dalam .env: tiada apa dihantar, dan butang "Hantar resit" admin masih boleh diguna.
 *
 * Isi template `resit_bayaran` di Meta (5 pemboleh ubah, ikut turutan):
 * Salam {{1}}. Bayaran RM {{2}} untuk {{3}} ({{4}}) telah diterima.
 * Resit: {{5}} (sah 90 hari). Terima kasih.
 */
class WhatsappResit
{
    public function __construct(private MesejWasap $mesej) {}

    public static function aktif(): bool
    {
        return filled(config('whatsapp.token')) && filled(config('whatsapp.phone_number_id'));
    }

    /** Pulangkan true jika resit dihantar dalam panggilan ini. Tidak pernah melempar ralat. */
    public function hantar(Transaction $transaksi): bool
    {
        $daftar = $transaksi->daftar;

        if (! self::aktif() || ! $daftar?->guardian_mobile || $transaksi->status !== 'success' || $transaksi->jumlah <= 0) {
            return false;
        }

        try {
            // Toyyibpay memanggil callback dua kali: hanya yang pertama menanda rekod ini boleh menghantar
            if (! $this->tanda($transaksi, now())) {
                return false;
            }
        } catch (\Throwable $e) {
            Log::error('Resit WhatsApp: gagal menanda rekod', ['transaksi' => $transaksi->id, 'ralat' => $e->getMessage()]);

            return false;
        }

        try {
            Http::withToken(config('whatsapp.token'))
                ->timeout(10)
                ->post($this->alamat(), $this->isi($transaksi))
                ->throw();

            return true;
        } catch (\Throwable $e) {
            // Buka semula supaya callback kedua boleh cuba lagi
            $this->tanda($transaksi, null);
            Log::error('Resit WhatsApp gagal dihantar', ['transaksi' => $transaksi->id, 'ralat' => $e->getMessage()]);

            return false;
        }
    }

    private function tanda(Transaction $transaksi, $masa): bool
    {
        return Transaction::whereKey($transaksi->id)
            ->when($masa, fn ($q) => $q->whereNull('resit_dihantar_pada'))
            ->update(['resit_dihantar_pada' => $masa]) === 1;
    }

    private function alamat(): string
    {
        return 'https://graph.facebook.com/'.config('whatsapp.versi').'/'.config('whatsapp.phone_number_id').'/messages';
    }

    private function isi(Transaction $transaksi): array
    {
        $daftar = $transaksi->daftar;
        $nilai = [
            $daftar->guardian_first_name,
            number_format((float) $transaksi->jumlah, 2),
            $daftar->student_name,
            $transaksi->keterangan(),
            $this->mesej->pautanResit($transaksi),
        ];

        return [
            'messaging_product' => 'whatsapp',
            'to' => MesejWasap::nombor($daftar->guardian_mobile),
            'type' => 'template',
            'template' => [
                'name' => config('whatsapp.template_resit'),
                'language' => ['code' => config('whatsapp.bahasa')],
                'components' => [[
                    'type' => 'body',
                    // Meta menolak baris baru dan ruang berlebihan dalam pemboleh ubah
                    'parameters' => array_map(fn ($teks) => [
                        'type' => 'text',
                        'text' => trim(preg_replace('/\s+/', ' ', (string) $teks)),
                    ], $nilai),
                ]],
            ],
        ];
    }
}
