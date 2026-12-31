{{-- Dibuka dari link WhatsApp peringatan kelas. Tag og: memberi thumbnail dalam WhatsApp, jadi mesti Blade (bukan Vue). --}}
@php
    $tajuk = "{$peringatan->kelas}: {$peringatan->topik}";
    $bila = "{$peringatan->tarikhPenuh()}, {$peringatan->masa}";
@endphp
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $tajuk }}</title>
    <meta name="description" content="{{ $bila }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Pusat Tuisyen Akademik Terbilang">
    <meta property="og:title" content="{{ $tajuk }}">
    <meta property="og:description" content="{{ $bila }}">
    <meta property="og:url" content="{{ $peringatan->pautan() }}">
    <meta property="og:image" content="{{ $peringatan->pautanBanner() }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="/images/logo-pwa.webp">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; }
        body { min-height: 100dvh; padding: 16px; background: #F3EDFD; color: #241A3D; font: 400 16px/1.5 Poppins, system-ui, sans-serif; }
        main { max-width: 560px; margin: 0 auto; overflow: hidden; border-radius: 28px; background: #fff; }
        img { display: block; width: 100%; height: auto; aspect-ratio: 1200 / 630; }
        .isi { padding: 24px; }
        h1 { font-size: 26px; line-height: 1.2; letter-spacing: -.02em; text-wrap: balance; }
        .topik { margin-top: 4px; font-size: 18px; }
        .bila { margin-top: 18px; font-weight: 600; }
        .masa { font-size: 24px; font-weight: 700; color: #5B21B6; }
        .nota { margin-top: 16px; padding: 14px 16px; border-radius: 16px; background: #FFF3C4; }
        a { display: grid; place-items: center; min-height: 52px; margin-top: 24px; border-radius: 999px; background: #5B21B6; color: #fff; font-weight: 600; text-decoration: none; }
        a:focus-visible { outline: 3px solid #A78BFA; outline-offset: 2px; }
    </style>
</head>
<body>
    <main>
        <img src="{{ $peringatan->pautanBanner() }}" width="1200" height="630" alt="">
        <div class="isi">
            <h1>{{ $peringatan->kelas }}</h1>
            <p class="topik">{{ $peringatan->topik }}</p>
            <p class="bila">{{ $peringatan->tarikhPenuh() }}</p>
            <p class="masa">{{ $peringatan->masa }}</p>
            @if ($peringatan->nota)
                <p class="nota">{{ $peringatan->nota }}</p>
            @endif
            <a href="{{ route('user.jadual') }}">Lihat jadual anak</a>
        </div>
    </main>
</body>
</html>
