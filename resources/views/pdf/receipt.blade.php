{{--
    Resit PDF. Hiasan (reben, buku, pingat) ada dalam resources/images/resit/latar.jpg.
    Dompdf tidak menyokong flex atau grid, jadi susun atur guna table dan kedudukan mutlak.
--}}
@php
    [$status, $warna, $tanda] = match ($transaction->status) {
        'success' => ['Dibayar', '#5B21B6', 'M7 12.5l3.4 3.4L17.200 9'],
        'failed' => ['Gagal', '#B3243F', 'M8.500 8.500l7 7M15.500 8.500l-7 7'],
        default => ['Belum bayar', '#8A5A00', 'M12 7v6.500M12 16.800v.2'],
    };
    $svg = fn (string $isi) => 'data:image/svg+xml;base64,'.base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">'.$isi.'</svg>');
    $ikon = fn (string $laluan) => $svg('<path fill="#4C1597" d="'.$laluan.'"/>');

    // Tahun/Tingkatan yang dipilih semasa daftar (hanya jika masih dalam kelas yang sama)
    $daftar = $transaction->daftar;
    $kelas = $daftar?->kelas === $transaction->kelas && $daftar?->tingkatan ? $daftar->tingkatan : $transaction->kelas;
    $subjek = $daftar?->subjek ?: (collect(config('pakej.kelas'))->firstWhere('nama', $transaction->kelas)['subjek'] ?? null);
    $bakiDaftar = $transaction->type === 'registration' && $transaction->status === 'success'
        ? app(\App\Services\YuranBulanan::class)->bakiPendaftaran($transaction->daftar_id, $transaction->id)
        : 0;

    $masa = ($transaction->tarikh ?? $transaction->created_at)->locale('ms');
    $baris = [
        ['Pelajar', $transaction->daftar?->pelajar?->nama ?? $transaction->daftar?->student_name ?? '-', $ikon('M12 3L0.500 9L12 15L21 10.300V17H23V9L12 3ZM5 13.200V17.200L12 21L19 17.200V13.200L12 17L5 13.200Z')],
        ['Kelas', $kelas, $ikon('M11.200 5.500C8.800 3.900 5.500 3.500 2 4V19C5.500 18.500 8.800 18.900 11.200 20.500ZM12.800 5.500C15.200 3.900 18.500 3.500 22 4V19C18.500 18.500 15.200 18.900 12.800 20.500Z')],
        ...($subjek ? [['Subjek', $subjek, $ikon('M4 5H20V8H4ZM4 10.500H20V13.500H4ZM4 16H14V19H4Z')]] : []),
        ['Dibayar oleh', trim($transaction->user?->name ?? $transaction->daftar?->guardian_first_name ?? '-'), $ikon('M12 12C14.800 12 17 9.800 17 7C17 4.200 14.800 2 12 2C9.200 2 7 4.200 7 7C7 9.800 9.200 12 12 12ZM12 14C7 14 3 16.500 3 20V22H21V20C21 16.500 17 14 12 14Z')],
        ['Tarikh', $masa->translatedFormat('j F Y').', '.$masa->format('g.i a'), $ikon('M7 2H9V4H15V2H17V4H21V8H3V4H7ZM3 9.500H21V22H3ZM6 12.500V15.500H9V12.500ZM10.500 12.500V15.500H13.500V12.500ZM15 12.500V15.500H18V12.500ZM6 17V20H9V17ZM10.500 17V20H13.500V17Z')],
        ['Rujukan bayaran', $transaction->bill_code, $ikon('M5 2H14V8H20V22H5ZM15.500 2.500L19.500 6.500H15.500ZM8 11V12.800H17V11ZM8 14.500V16.300H17V14.500ZM8 18V19.800H13V18Z')],
    ];

    if ($bakiDaftar > 0) {
        $baris[] = ['Baki wajib dibayar', 'RM '.number_format($bakiDaftar, 2), $ikon('M12 2a10 10 0 1 0 0 20a10 10 0 0 0 0-20ZM11 6H13V13H11ZM11 15H13V18H11Z')];
    }
@endphp
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <title>Resit {{ $transaction->nomborResit() }}</title>
    <style>
        @font-face { font-family: Poppins; font-weight: normal; src: url("{{ resource_path('fonts/Poppins-Regular.ttf') }}") format("truetype"); }
        @font-face { font-family: Poppins; font-weight: bold; src: url("{{ resource_path('fonts/Poppins-SemiBold.ttf') }}") format("truetype"); }
        @page { size: 420pt 700pt; margin: 0; }
        * { margin: 0; padding: 0; }
        body { font-family: Poppins, Helvetica, sans-serif; color: #241A3D; font-size: 11pt; line-height: 1; }
        table { border-collapse: collapse; }
        td { vertical-align: middle; }
        .mutlak { position: absolute; }
        .latar { top: 0; left: 0; width: 420pt; height: 700pt; }
        .logo { top: 26pt; left: 26pt; width: 54pt; height: 54pt; border-radius: 14pt; background: #fff; text-align: center; }
        .logo img { width: 46pt; margin-top: 4pt; }
        .nama { top: 37pt; left: 90pt; width: 170pt; color: #fff; font-size: 12.5pt; font-weight: bold; }
        .resit { top: 28pt; right: 26pt; width: 150pt; color: #fff; text-align: right; }
        .resit b { font-size: 23pt; line-height: 1; }
        .tengah { left: 0; width: 420pt; text-align: center; }
        .butiran { top: 262pt; left: 34pt; width: 352pt; }
        .butiran td { padding: 6pt 0; line-height: 1.15; border-bottom: .75pt solid #E3DAF5; }
        .butiran .akhir td { border-bottom: 0; }
        .butiran img { width: 17pt; height: 17pt; margin-top: 4pt; }
        .label { width: 112pt; color: #584C76; }
        .nilai { font-weight: bold; text-align: right; }
    </style>
</head>
<body>
    <img class="mutlak latar" src="{{ resource_path('images/resit/latar.jpg') }}" alt="">

    <div class="mutlak logo"><img src="{{ public_path('images/logo-pwa.png') }}" alt=""></div>
    <p class="mutlak nama">Pusat Tuisyen<br>Akademik Terbilang</p>
    <div class="mutlak resit"><b>Resit</b><br><span style="font-size: 10pt">{{ $transaction->nomborResit() }}</span></div>

    <p class="mutlak tengah" style="top: 116pt; font-size: 14pt; font-weight: bold">{{ $transaction->keterangan() }}</p>
    <p class="mutlak tengah" style="top: 135pt; font-size: 35pt; font-weight: bold; line-height: 1">RM {{ number_format($transaction->jumlah, 2) }}</p>

    <div class="mutlak" style="top: 210pt; left: 130pt; width: 160pt; height: 40pt; border-radius: 20pt; background: #fff"></div>
    <div class="mutlak" style="top: 213pt; left: 133pt; width: 154pt; height: 34pt; border-radius: 17pt; background: {{ $warna }}">
        <table style="margin: 5pt auto 0">
            <tr>
                <td style="width: 30pt"><img style="width: 23pt; height: 23pt" src="{{ $svg('<circle cx="12" cy="12" r="11" fill="#ffffff"/><path d="'.$tanda.'" fill="none" stroke="'.($transaction->status === 'success' ? '#12924F' : $warna).'" stroke-width="2.800" stroke-linecap="round" stroke-linejoin="round"/>') }}" alt=""></td>
                <td style="color: #fff; font-size: 14pt; font-weight: bold; line-height: 1">{{ $status }}</td>
            </tr>
        </table>
    </div>

    <table class="mutlak butiran">
        @foreach ($baris as [$label, $nilai, $gambar])
            <tr class="{{ $loop->last ? 'akhir' : '' }}">
                <td style="width: 28pt"><img src="{{ $gambar }}" alt=""></td>
                <td class="label">{{ $label }}</td>
                <td class="nilai">{{ $nilai }}</td>
            </tr>
        @endforeach
    </table>

    <p class="mutlak" style="top: 542pt; left: 60pt; width: 300pt; text-align: center; color: #4C1597; font-size: 10pt; font-weight: bold">Terima kasih kerana memilih<br>Pusat Tuisyen Akademik Terbilang</p>
    <p class="mutlak" style="top: 656pt; left: 165pt; width: 150pt; text-align: center; color: #fff; font-size: 7.5pt">Dijana oleh sistem. Pertanyaan: WhatsApp {{ preg_replace('/^6(\d{3})(\d+)$/', '$1-$2', config('pusat.telefon_admin')) }}</p>
</body>
</html>
