<?php

namespace App\Services;

use Illuminate\Support\Carbon;

/** Tukar antara input jam borang ("20:00") dan teks dengan am/pm ("8.00pm - 10.00pm"). */
class JulatMasa
{
    /** Peraturan validation untuk medan mula dan tamat. */
    public const PERATURAN = [
        'mula' => ['nullable', 'required_with:tamat', 'date_format:H:i'],
        'tamat' => ['nullable', 'date_format:H:i', 'after:mula'],
    ];

    public const MESEJ = [
        'mula.required_with' => 'Isi masa mula juga.',
        'tamat.after' => 'Masa tamat mesti selepas masa mula.',
    ];

    public static function teks(?string $mula, ?string $tamat): ?string
    {
        return collect([$mula, $tamat])
            ->filter()
            ->map(fn (string $jam) => Carbon::parse($jam)->format('g.ia'))
            ->implode(' - ') ?: null;
    }

    /** @return array{mula: string, tamat: string} */
    public static function medan(?string $masa): array
    {
        [$mula, $tamat] = KelasAkanDatang::waktu((string) $masa) + ['', ''];

        return ['mula' => $mula, 'tamat' => $tamat];
    }
}
