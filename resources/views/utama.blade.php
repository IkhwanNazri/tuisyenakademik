{{-- Template homepage awam (Vue). Asing daripada app.blade.php: tiada splash, ada SEO dan bot cari kelas. --}}
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title inertia>Pusat Tuisyen Akademik Terbilang, Tanjong Karang</title>
    <meta name="description" content="Kelas, jadual dan yuran {{ config('pakej.sesi') }} di Pusat Tuisyen Akademik Terbilang, Tanjong Karang.">
    <meta name="google-site-verification" content="91QjRmcCyKwsj1Vywvpa1Tzf5xbytaH2WVSJHnoewSo">
    <meta name="theme-color" content="#ffffff">
    <link rel="icon" href="/images/logo-pwa.webp">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/ikon-app/terbilang-180.png">
    <link rel="preload" as="image" href="/images/utama/pelajar.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..800&display=swap">
    @vite(['resources/css/app.css', 'resources/js/inertia.js'])
    @inertiaHead
</head>
<body>
    @inertia
    <noscript>
        <h1>Pusat Tuisyen Akademik Terbilang</h1>
        <ul>@foreach (config('pakej.kelas') as $k)<li><a href="{{ route('daftar', ['kelas' => $k['nama']]) }}">{{ $k['nama'] }}</a>: {{ $k['subjek'] }}. {{ implode(' & ', $k['hari']) }}, {{ $k['masa'] }}. RM{{ $k['yuran'] }} sebulan.</li>@endforeach</ul>
    </noscript>
    @include('components.bot-kelas')
    <style>
        /* Bot ikut warna homepage. Di telefon ia dibuka dari menu bawah. */
        body #bot-kelas { --utama: #5A24B0; --warna: linear-gradient(135deg, #7B3FE0, #4A1A96); --lembut: #F4EFFE; --teks: #21093F; --malap: #62567A; font-family: Gabarito, sans-serif; }
        body #bot-kelas .bot-buka { bottom: 26px; right: 96px; height: 56px; font-weight: 600; box-shadow: 0 12px 28px -10px rgba(74, 26, 150, .7); }
        body #bot-kelas .bot-pilihan { border-color: #E9E0FB; }
        body #bot-kelas .bot-pilihan > * { background: #EDE4FD; }
        body #bot-kelas :is(button, a):focus-visible { outline-color: #A77BF3; }
        @media (max-width: 760px) { body #bot-kelas .bot-buka { display: none; } }
    </style>
</body>
</html>
