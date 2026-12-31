<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Hantar template WhatsApp terus dari server (Meta Cloud API). Tetapan: config/whatsapp.php */
class WasapAuto
{
    public static function aktif(): bool
    {
        return filled(config('whatsapp.token')) && filled(config('whatsapp.phone_number_id'));
    }

    /** Melempar ralat jika Meta menolak mesej. */
    public function hantar(string $telefon, string $template, array $nilai, ?string $gambar = null): void
    {
        $komponen = [[
            'type' => 'body',
            // Meta menolak baris baru dan ruang berlebihan dalam pemboleh ubah
            'parameters' => array_map(fn ($teks) => [
                'type' => 'text',
                'text' => trim(preg_replace('/\s+/', ' ', (string) $teks)) ?: '-',
            ], $nilai),
        ]];

        if ($gambar) {
            array_unshift($komponen, ['type' => 'header', 'parameters' => [['type' => 'image', 'image' => ['link' => $gambar]]]]);
        }

        $jawapan = Http::withToken(config('whatsapp.token'))
            ->timeout(15)
            ->post('https://graph.facebook.com/'.config('whatsapp.versi').'/'.config('whatsapp.phone_number_id').'/messages', [
                'messaging_product' => 'whatsapp',
                'to' => MesejWasap::nombor($telefon),
                'type' => 'template',
                'template' => [
                    'name' => $template,
                    'language' => ['code' => config('whatsapp.bahasa')],
                    'components' => $komponen,
                ],
            ]);

        if ($jawapan->failed()) {
            throw new RuntimeException($jawapan->json('error.message') ?? "WhatsApp menjawab {$jawapan->status()}");
        }
    }
}
