{{-- Resit A5. Dompdf tidak menyokong flex, grid atau gradient, jadi susun atur guna table. --}}
@php
    $berjaya = $transaction->status === 'success';
    $status = match ($transaction->status) { 'success' => 'DIBAYAR', 'failed' => 'GAGAL', default => 'BELUM BAYAR' };
    $tarikh = ($transaction->tarikh ?? $transaction->created_at)->locale('ms');
    $baris = [
        'Pelajar' => $transaction->daftar?->student_name ?? '-',
        'Kelas' => $transaction->kelas,
        'Dibayar oleh' => $transaction->user?->name ?? $transaction->daftar?->guardian_first_name ?? '-',
        'Tarikh' => $tarikh->translatedFormat('j F Y, g:i a'),
        'Rujukan bayaran' => $transaction->bill_code,
    ];
@endphp
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <title>Resit {{ $transaction->nomborResit() }}</title>
    <style>
        @page { size: a5 portrait; margin: 0; }
        * { margin: 0; padding: 0; }
        body { font-family: Helvetica, sans-serif; color: #241A3D; font-size: 11pt; line-height: 1.4; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: middle; }
        .kepala { background: #4C1597; color: #fff; height: 128pt; }
        .kepala td { padding: 26pt 30pt 0; vertical-align: top; }
        .logo { width: 52pt; height: 52pt; background: #fff; border-radius: 14pt; text-align: center; }
        .logo img { width: 40pt; margin-top: 6pt; }
        .nama { font-size: 13pt; font-weight: bold; line-height: 1.25; }
        .kanan { text-align: right; }
        .kecil { font-size: 9.5pt; }
        .resit { font-size: 22pt; font-weight: bold; line-height: 1; }

        /* Kad jumlah naik menutup jalur ungu */
        .kad { margin: -34pt 30pt 0; background: #FFD84D; border-radius: 16pt; }
        .kad td { padding: 16pt 20pt; }
        .jumlah { font-size: 32pt; font-weight: bold; line-height: 1.05; }
        .cop { display: inline-block; padding: 6pt 13pt; border: 2pt solid #0B6B45; border-radius: 8pt; color: #0B6B45; background: #fff; font-size: 12pt; font-weight: bold; }
        .cop.belum { border-color: #B3243F; color: #B3243F; }

        .butiran { margin: 24pt 30pt 0; width: auto; }
        .butiran td { padding: 10pt 0; border-bottom: 1pt solid #E6DDF7; }
        .butiran .label { width: 34%; color: #655A80; }
        .butiran .nilai { font-weight: bold; text-align: right; }
        .kaki { position: absolute; bottom: 24pt; left: 30pt; right: 30pt; color: #655A80; font-size: 9pt; }
    </style>
</head>
<body>
    <table class="kepala">
        <tr>
            <td style="width: 52pt; padding-right: 0"><div class="logo"><img src="{{ public_path('images/logo-pwa.png') }}" alt=""></div></td>
            <td style="padding-left: 12pt; padding-top: 34pt"><p class="nama">Pusat Tuisyen<br>Akademik Terbilang</p></td>
            <td class="kanan" style="padding-top: 34pt"><p class="resit">Resit</p><p class="kecil" style="margin-top: 5pt">{{ $transaction->nomborResit() }}</p></td>
        </tr>
    </table>

    <div class="kad">
        <table>
            <tr>
                <td><p>{{ $transaction->keterangan() }}</p><p class="jumlah">RM {{ number_format($transaction->jumlah, 2) }}</p></td>
                <td class="kanan"><span class="cop {{ $berjaya ? '' : 'belum' }}">{{ $status }}</span></td>
            </tr>
        </table>
    </div>

    <table class="butiran" style="width: 360pt">
        @foreach ($baris as $label => $nilai)
            <tr><td class="label">{{ $label }}</td><td class="nilai">{{ $nilai }}</td></tr>
        @endforeach
    </table>

    <div class="kaki">
        <p>Resit ini dijana oleh sistem, tandatangan tidak diperlukan.</p>
        <p>Pertanyaan: WhatsApp {{ preg_replace('/^6(\d{3})(\d+)$/', '$1-$2', config('pusat.telefon_admin')) }}</p>
    </div>
</body>
</html>
