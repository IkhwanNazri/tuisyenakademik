@php
    // Kelas, jadual dan yuran datang dari config/pakej.php (sama dengan borang /daftar dan bot).
    $sesi = config('pakej.sesi');
    $wasap = 'https://wa.me/'.config('pusat.telefon_admin').'?text=Infotuisyen';
    $peta = 'https://www.google.com/maps/search/?api=1&query=Pusat+Tuisyen+Akademik+Terbilang+Tanjong+Karang';
    $minggu = ['Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat', 'Sabtu'];
    $kelas = collect(config('pakej.kelas'))->values()->map(fn ($k) => [
        ...$k,
        'hariTeks' => implode(' & ', $k['hari']),
        'waktu' => str_replace(' - ', ' – ', $k['masa']),
        'jam' => count($k['hari']) * 2, // setiap kelas 2 jam
        'pautan' => route('daftar', ['kelas' => $k['nama']]),
    ]);
    $awal = $kelas->first();
    // Kelas pagi dahulu, kemudian malam
    $ikutHari = fn ($h) => $kelas->filter(fn ($k) => in_array($h, $k['hari']))
        ->sortBy(fn ($k) => strtotime(str_replace('.', ':', explode(' - ', $k['masa'])[0])));
@endphp
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <script>try{if(localStorage.getItem('tema')==='gelap')document.documentElement.classList.add('dark')}catch(e){}</script>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ config('app.name', 'Pusat Tuisyen Akademik Terbilang') }}</title>
    <meta name="description" content="Kelas, jadual dan yuran {{ $sesi }} di Pusat Tuisyen Akademik Terbilang, Tanjong Karang.">
    <meta name="google-site-verification" content="91QjRmcCyKwsj1Vywvpa1Tzf5xbytaH2WVSJHnoewSo" />
    <link rel="icon" type="image/png" href="{{ asset('images/logo-01.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-01.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400..600&display=swap">

    <style>
        /* Satu warna sahaja (nila logo), untuk tindakan dan pilihan. Selebihnya neutral. */
        :root {
            --latar: #fff; --lapis: #F5F5F7; --pilih: #fff; --teks: #1D1D1F; --malap: #66666B; --garis: #D9D9DE;
            --tint: #36389A; --tint-teks: #36389A; --kaca: rgba(255, 255, 255, .78);
            /* spring tanpa lantunan */
            --spring: linear(0, .046 4%, .154 9%, .39 18%, .594 27%, .745 36%, .846 45%, .911 54%, .966 67%, .991 82%, 1);
            color-scheme: light;
        }
        .dark {
            --latar: #000; --lapis: #1C1C1E; --pilih: #3A3A3D; --teks: #F5F5F7; --malap: #A1A1A8; --garis: #38383B;
            --tint: #5557CF; --tint-teks: #A9AAFF; --kaca: rgba(0, 0, 0, .72);
            color-scheme: dark;
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; scroll-padding-top: 56px; -webkit-text-size-adjust: 100%; -webkit-font-smoothing: antialiased; }
        body { margin: 0; background: var(--latar); color: var(--teks); font: 400 1.0625rem/1.47 -apple-system, 'SF Pro Text', 'Inter', system-ui, sans-serif; letter-spacing: -.012em; font-optical-sizing: auto; }
        h1, h2, h3, p, dl, dd, ol, ul, fieldset { margin: 0; padding: 0; border: 0; }
        ol, ul { list-style: none; }
        h1, h2, h3, th, b { font-weight: 600; }
        h2 { font-size: clamp(2rem, 4vw, 3rem); line-height: 1.08; letter-spacing: -.028em; }
        p { text-wrap: pretty; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; letter-spacing: inherit; color: inherit; border: 0; background: none; padding: 0; cursor: pointer; }
        a, button, label { -webkit-tap-highlight-color: transparent; touch-action: manipulation; }
        :focus-visible { outline: 3px solid var(--tint-teks); outline-offset: 3px; border-radius: 8px; }
        .lebar { width: min(1120px, 100% - 48px); margin-inline: auto; }
        .malap { color: var(--malap); }
        .langkau { position: fixed; z-index: 100; top: 8px; left: 8px; padding: 12px 20px; border-radius: 12px; background: var(--tint); color: #fff; }
        .langkau:not(:focus) { transform: translateY(-200%); }

        .butang { display: inline-flex; align-items: center; justify-content: center; min-height: 48px; padding: 0 24px; border-radius: 999px; background: var(--tint); color: #fff; font-weight: 500; white-space: nowrap; transition: transform .1s ease-out; }
        .butang:focus-visible { border-radius: 999px; }
        .butang.lembut { background: var(--lapis); color: var(--tint-teks); }
        .butang:active { transform: scale(.96); }
        .taut { display: inline-flex; align-items: center; min-height: 44px; color: var(--tint-teks); }
        @media (hover: hover) { .taut:hover, .kepala a:not(.butang):hover { text-decoration: underline; text-underline-offset: 4px; } }

        /* ---------- Kepala ---------- */
        .kepala { position: sticky; top: 0; z-index: 50; background: var(--kaca); -webkit-backdrop-filter: blur(20px) saturate(180%); backdrop-filter: blur(20px) saturate(180%); }
        .kepala > div { display: flex; align-items: center; gap: 28px; min-height: 56px; font-size: .9375rem; }
        .jenama { display: flex; align-items: center; gap: 10px; margin-right: auto; font-weight: 600; }
        .jenama img { width: 34px; height: 34px; object-fit: contain; }
        .dark .jenama img { filter: brightness(0) invert(1); }
        .kepala .pautan { display: inline-flex; align-items: center; min-height: 44px; }
        .kepala .butang { min-height: 36px; padding: 0 16px; position: relative; }
        .kepala .butang::after { content: ''; position: absolute; inset: -4px 0; }
        .ikon-butang { display: grid; place-items: center; width: 44px; height: 44px; margin-inline: -12px; }
        .ikon-butang svg { grid-area: 1 / 1; width: 20px; height: 20px; transition: opacity .3s, scale .3s, filter .3s; transition-timing-function: cubic-bezier(.2, 0, 0, 1); }
        html:not(.dark) .matahari, .dark .bulan { opacity: 0; scale: .25; filter: blur(4px); }

        /* ---------- Pembuka ---------- */
        .pembuka { display: grid; grid-template-columns: minmax(0, 1fr) 460px; align-items: center; gap: 72px; padding-block: 64px 112px; }
        h1 { font-size: clamp(2.625rem, 5.6vw, 4.5rem); line-height: 1.03; letter-spacing: -.04em; text-wrap: balance; }
        .pembuka .kata > p:first-of-type { max-width: 30em; margin-top: 24px; font-size: 1.25rem; line-height: 1.45; color: var(--malap); }
        .barisan { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 32px; }
        .fakta { display: flex; flex-wrap: wrap; align-items: center; gap: 0 28px; margin-top: 28px; }

        /* Pilih kelas: jadual dan bayaran terus nampak */
        .pilih { padding: 28px; border-radius: 28px; background: var(--lapis); }
        .pilih legend { padding: 0; font-size: 1.375rem; font-weight: 600; letter-spacing: -.022em; }
        .pilihan { position: relative; display: grid; grid-template-columns: 1fr 1fr; margin-top: 16px; }
        .pilihan label { position: relative; display: flex; align-items: center; min-height: 46px; padding: 0 14px; border-radius: 12px; cursor: pointer; }
        .pilihan input { position: absolute; opacity: 0; pointer-events: none; }
        .pilihan label:has(:checked) { font-weight: 600; }
        .pilihan label:has(:focus-visible) { outline: 3px solid var(--tint-teks); outline-offset: -3px; }
        .penanda { position: absolute; top: 0; left: 0; width: 50%; height: 46px; border-radius: 12px; background: var(--pilih); box-shadow: 0 1px 3px rgba(0, 0, 0, .12); transition: transform .4s var(--spring); }
        .butiran { margin-top: 16px; }
        .butiran > div { display: flex; justify-content: space-between; gap: 24px; padding: 9px 0; border-top: 1px solid var(--garis); }
        .butiran dt { flex: none; color: var(--malap); }
        .butiran dd { text-align: right; font-variant-numeric: tabular-nums; }
        .butiran .dua { min-height: 68px; }
        .butiran .jumlah { align-items: baseline; padding-top: 14px; }
        .butiran .jumlah dt { color: var(--teks); font-weight: 600; }
        .butiran .jumlah dd { font-size: 2rem; font-weight: 600; line-height: 1.1; letter-spacing: -.03em; }
        .pilih .butang { width: 100%; margin-top: 16px; }

        /* ---------- Senarai kelas ---------- */
        .kelas { padding-bottom: 112px; }
        .kelas h2 + p { margin-top: 8px; font-size: 1.25rem; }
        table { width: 100%; margin-top: 40px; border-collapse: collapse; text-align: left; font-variant-numeric: tabular-nums; }
        th, td { padding: 20px 24px 20px 0; vertical-align: top; border-bottom: 1px solid var(--garis); }
        thead th { padding-block: 0 12px; font-size: .9375rem; font-weight: 400; color: var(--malap); }
        tbody th { width: 34%; font-size: 1.25rem; letter-spacing: -.02em; }
        tbody th span, td span { display: block; font-size: .9375rem; font-weight: 400; letter-spacing: -.005em; color: var(--malap); }
        td { padding-top: 22px; white-space: nowrap; }
        td:last-child, th:last-child { padding-right: 0; text-align: right; }
        td .butang { min-height: 40px; margin-top: -4px; padding: 0 18px; font-size: .9375rem; }

        /* ---------- Jadual minggu ---------- */
        .jadual { padding-block: 96px; background: var(--lapis); }
        .jadual-atas { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 8px 24px; }
        .minggu { display: grid; grid-template-columns: repeat(6, 1fr); gap: 20px; margin-top: 40px; }
        .minggu h3 { padding-bottom: 12px; font-size: 1.0625rem; }
        .minggu .kini h3 { color: var(--tint-teks); }
        .minggu .kini h3::after { content: ', hari ini'; font-weight: 400; }
        .minggu ul li { padding: 12px 0 16px; border-top: 1px solid var(--garis); font-size: .9375rem; line-height: 1.4; font-variant-numeric: tabular-nums; }
        .minggu b { display: block; font-size: 1.0625rem; }
        .minggu span { white-space: nowrap; color: var(--malap); }

        footer { padding-block: 32px 120px; font-size: .875rem; color: var(--malap); }

        /* ---------- Poster ---------- */
        .poster { width: min(600px, 100% - 32px); max-height: calc(100dvh - 32px); margin: auto; padding: 0; border: 0; border-radius: 24px; background: #fff; color: #1D1D1F; opacity: 0; transform: scale(.96); transition: opacity .25s ease-out, transform .35s var(--spring), overlay .25s allow-discrete, display .25s allow-discrete; }
        .poster[open] { opacity: 1; transform: none; }
        .poster::backdrop { background: rgba(0, 0, 0, .45); }
        @starting-style { .poster[open] { opacity: 0; transform: scale(.96); } }
        .poster > div { display: flex; align-items: center; justify-content: space-between; padding: 8px 20px 0 24px; }
        .poster h2 { font-size: 1.25rem; letter-spacing: -.02em; }
        .poster img { display: block; width: 100%; height: auto; }

        /* ---------- Bantuan ---------- */
        .wasap { position: fixed; right: 24px; bottom: 24px; z-index: 60; display: grid; place-items: center; width: 52px; height: 52px; border-radius: 50%; background: #1A8F4C; color: #fff; transition: transform .1s ease-out; }
        .wasap:focus-visible { border-radius: 50%; }
        .wasap:active { transform: scale(.96); }
        .wasap svg { width: 28px; height: 28px; }
        body #bot-kelas { --utama: #36389A; --warna: #36389A; --lembut: #F5F5F7; --teks: #1D1D1F; --malap: #66666B; }
        body #bot-kelas .bot-buka { right: 88px; bottom: 24px; width: auto; height: 52px; padding: 0 20px; background: var(--kaca); color: var(--tint-teks); font-size: 1rem; font-weight: 500; box-shadow: 0 0 0 1px var(--garis); -webkit-backdrop-filter: blur(20px) saturate(180%); backdrop-filter: blur(20px) saturate(180%); }
        body #bot-kelas .bot-buka svg { display: none; }
        body #bot-kelas .bot-buka span { display: inline; }
        body #bot-kelas h2 { letter-spacing: -.02em; line-height: 1.2; }
        body #bot-kelas .bot-logo { display: none; }
        body #bot-kelas .bot-pilihan { border-color: var(--garis); }
        body #bot-kelas .bot-pilihan > * { background: var(--lapis); color: var(--tint-teks); font-weight: 500; }
        .dark body #bot-kelas .bot-panel { --lembut: #2C2C2E; --teks: #F5F5F7; --malap: #A1A1A8; background: #1C1C1E; }
        .dark body #bot-kelas .bot-pilihan > * { background: #2C2C2E; }
        .bar { display: none; }

        @media (max-width: 1000px) {
            .pembuka { grid-template-columns: 1fr; gap: 48px; padding-block: 48px 80px; }
            .pilih { max-width: 560px; }
            .minggu { grid-template-columns: 1fr; gap: 0; margin-top: 24px; }
            .minggu > li { display: grid; grid-template-columns: 7rem 1fr; border-top: 1px solid var(--garis); }
            .minggu h3 { padding: 14px 0; }
            .minggu .kini h3::after { content: 'Hari ini'; display: block; font-size: .875rem; }
            .minggu ul li { padding-block: 14px; }
            .minggu ul li:first-child { border-top: 0; }
        }
        @media (max-width: 767px) {
            .lebar { width: calc(100% - 40px); }
            .kepala > div { gap: 20px; }
            .kepala .pautan, .wasap { display: none; }
            .pembuka { gap: 40px; padding-block: 32px 72px; }
            .pembuka .kata > p:first-of-type { margin-top: 16px; font-size: 1.125rem; }
            .barisan { margin-top: 24px; }
            .barisan .butang { flex: 1; }
            .fakta { margin-top: 16px; }
            .pilih { margin-inline: -8px; padding: 24px 20px 20px; border-radius: 24px; }

            /* Jadual jadi senarai */
            .kelas { padding-bottom: 72px; }
            .kelas h2 + p { font-size: 1.125rem; }
            table { margin-top: 24px; }
            table, tbody { display: block; }
            thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
            tbody tr { display: grid; grid-template-columns: 1fr auto; gap: 0 16px; padding-block: 18px; border-top: 1px solid var(--garis); }
            tbody th, tbody td { width: auto; padding: 0; border: 0; }
            tbody th { grid-column: 1; }
            .k-jadual { grid-area: 2 / 1 / 3 / 3; margin-top: 10px; }
            .k-bulan { grid-area: 1 / 2; font-size: 1.25rem; font-weight: 600; text-align: right; letter-spacing: -.02em; }
            .k-kecil { grid-column: 1; font-size: .9375rem; color: var(--malap); }
            .k-kecil::before { content: attr(data-label) ' '; }
            .k-daftar { grid-area: 3 / 2 / 5 / 3; align-self: end; }
            td .butang { min-height: 44px; margin: 0; }
            .k-jadual { margin-bottom: 10px; }

            .jadual { padding-block: 64px; }
            footer { padding-bottom: calc(96px + env(safe-area-inset-bottom)); }

            .bar { position: fixed; inset: auto 0 0; z-index: 60; display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); padding-bottom: env(safe-area-inset-bottom); background: var(--kaca); -webkit-backdrop-filter: blur(30px) saturate(180%); backdrop-filter: blur(30px) saturate(180%); box-shadow: 0 -.5px 0 var(--garis); }
            .bar :is(a, button) { display: grid; justify-items: center; align-content: center; gap: 3px; min-height: 58px; font-size: .75rem; font-weight: 500; line-height: 1.2; letter-spacing: 0; color: var(--malap); }
            .bar svg { width: 24px; height: 24px; }
            .bar [aria-current] { color: var(--tint-teks); }
            body #bot-kelas .bot-buka { display: none; } /* dibuka dari menu bawah */
        }
        @media (max-width: 359px) { .ikon-butang { display: none; } .pilihan label { padding: 0 8px; font-size: .9375rem; white-space: nowrap; } .bar :is(a, button) { font-size: .6875rem; } }
        @media (prefers-reduced-transparency: reduce) { .kepala, .bar, body #bot-kelas .bot-buka { background: var(--latar); -webkit-backdrop-filter: none; backdrop-filter: none; } }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .penanda, .butang, .wasap, .ikon-butang svg { transition: none; }
            .poster { transform: none; transition-property: opacity, overlay, display; }
        }
    </style>
</head>
<body>
    <a href="#kelas" class="langkau">Terus ke senarai kelas</a>

    <header class="kepala">
        <div class="lebar">
            <a href="/" class="jenama"><img src="{{ asset('images/logo-pwa.webp') }}" alt="Pusat Tuisyen" width="34" height="34">Akademik Terbilang</a>
            <a href="#kelas" class="pautan">Kelas</a>
            <a href="#jadual" class="pautan">Jadual</a>
            <a href="{{ route('login') }}" class="pautan">Log masuk</a>
            <button type="button" class="ikon-butang" data-tema aria-label="Mod gelap" aria-pressed="false">
                <svg class="bulan" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true"><path d="M20 14.500A8.500 8.500 0 0 1 9.500 4a8.500 8.500 0 1 0 10.500 10.500Z"/></svg>
                <svg class="matahari" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.900 4.900l1.400 1.400M17.700 17.700l1.400 1.400M4.900 19.100l1.400-1.400M17.700 6.300l1.400-1.400"/></svg>
            </button>
            <a href="{{ route('daftar') }}" class="butang">Daftar</a>
        </div>
    </header>

    <main>
        <section class="lebar pembuka">
            <div class="kata">
                <h1>Belajar lebih pintar, bukan lebih keras.</h1>
                <p>Sertai komuniti pelajar cemerlang kami. Dapatkan bimbingan eksklusif dengan teknik pembelajaran abad ke-21.</p>
                <div class="barisan">
                    <a href="#kelas" class="butang lembut">Lihat kelas</a>
                    <a href="{{ route('login') }}" class="butang lembut">Log masuk</a>
                </div>
                <p class="fakta"><span>200+ pelajar berjaya 2025</span><a href="{{ $peta }}" target="_blank" rel="noopener" class="taut">Kami di sini, Tanjong Karang</a></p>
            </div>

            <div class="pilih" data-pilih>
                <fieldset>
                    <legend>Anak masuk kelas mana?</legend>
                    <div class="pilihan">
                        <span class="penanda" aria-hidden="true"></span>
                        @foreach ($kelas as $k)
                            <label><input type="radio" name="kelas" value="{{ $loop->index }}" autocomplete="off" @checked($loop->first)>{{ $k['nama'] }}</label>
                        @endforeach
                    </div>
                </fieldset>
                <dl class="butiran" aria-live="polite">
                    <div class="dua"><dt>Subjek</dt><dd data-isi="subjek">{{ $awal['subjek'] }}</dd></div>
                    <div class="dua"><dt>Jadual</dt><dd><span data-isi="hariTeks">{{ $awal['hariTeks'] }}</span><br><span data-isi="waktu">{{ $awal['waktu'] }}</span></dd></div>
                    <div><dt>Bulanan</dt><dd>RM<span data-isi="yuran">{{ $awal['yuran'] }}</span></dd></div>
                    <div><dt>Buku &amp; modul</dt><dd>RM<span data-isi="modul">{{ $awal['modul'] }}</span></dd></div>
                    <div><dt>Daftar</dt><dd>RM<span data-isi="pendaftaran">{{ $awal['pendaftaran'] }}</span></dd></div>
                    <div class="jumlah"><dt>Bayaran pertama</dt><dd>RM<span data-isi="jumlah">{{ $awal['jumlah'] }}</span></dd></div>
                </dl>
                <a href="{{ $awal['pautan'] }}" class="butang" data-daftar>Daftar&nbsp;<span data-isi="nama">{{ $awal['nama'] }}</span></a>
            </div>
        </section>

        <section id="kelas" class="kelas" data-bahagian>
            <div class="lebar">
                <h2>Kelas &amp; yuran</h2>
                <p class="malap">Pengambilan sesi Mac {{ $sesi }}. Tempat terhad.</p>
                <table role="table">
                    <thead role="rowgroup"><tr role="row"><th role="columnheader">Kelas</th><th role="columnheader">Jadual</th><th role="columnheader">Bulanan</th><th role="columnheader">Buku &amp; modul</th><th role="columnheader">Daftar</th><th role="columnheader" aria-label="Tindakan"></th></tr></thead>
                    <tbody role="rowgroup">
                        @foreach ($kelas as $k)
                            <tr role="row">
                                <th scope="row" role="rowheader">{{ $k['nama'] }}<span>{{ $k['subjek'] }}</span></th>
                                <td role="cell" class="k-jadual">{{ $k['hariTeks'] }}<span>{{ $k['waktu'] }}, {{ $k['jam'] }} jam seminggu</span></td>
                                <td role="cell" class="k-bulan">RM{{ $k['yuran'] }}</td>
                                <td role="cell" class="k-kecil" data-label="Buku &amp; modul">RM{{ $k['modul'] }}</td>
                                <td role="cell" class="k-kecil" data-label="Daftar">RM{{ $k['pendaftaran'] }}</td>
                                <td role="cell" class="k-daftar"><a href="{{ $k['pautan'] }}" class="butang lembut" aria-label="Daftar {{ $k['nama'] }}">Daftar</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section id="jadual" class="jadual" data-bahagian>
            <div class="lebar">
                <div class="jadual-atas">
                    <h2>Jadual tuisyen {{ $sesi }}</h2>
                    <button type="button" class="taut" data-poster aria-haspopup="dialog">Lihat poster yuran</button>
                </div>
                <ol class="minggu">
                    @foreach ($minggu as $i => $h)
                        <li data-hari="{{ $i + 1 }}">
                            <h3>{{ $h }}</h3>
                            <ul>
                                @foreach ($ikutHari($h) as $k)
                                    <li><b>{{ $k['nama'] }}</b><span>{{ $k['waktu'] }}</span></li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    </main>

    <footer class="lebar">© {{ $sesi }} Pusat Tuisyen Terbilang. Built for Excellence &amp; Digital Native.</footer>

    @php($ikonWasap = '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" d="M3 21l1.400-4.700A9 9 0 1 1 7.900 19.700L3 21Z"/><path fill="currentColor" d="M9.200 7.300c-.2-.5-.4-.5-.7-.5-.6 0-1.500.6-1.500 2 0 2.900 3.900 7.100 7.200 7.100 1.500 0 2.400-.9 2.400-2 0-.3-.1-.4-.3-.5l-1.900-.9c-.3-.1-.5-.1-.7.2l-.6.8c-.2.2-.4.2-.6.1-1.300-.6-2.500-1.600-3.100-2.900-.1-.2 0-.4.1-.5l.5-.6c.2-.2.2-.4.1-.6l-.9-1.700Z"/></svg>')
    <a href="{{ $wasap }}" target="_blank" rel="noopener" class="wasap" aria-label="Tanya kami di WhatsApp">{!! $ikonWasap !!}</a>

    <nav class="bar" aria-label="Menu bawah">
        <a href="#kelas"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true"><path d="M12 6c-2-1.500-5-2-9-2v14c4 0 7 .5 9 2 2-1.500 5-2 9-2V4c-4 0-7 .5-9 2ZM12 6v14"/></svg>Kelas</a>
        <a href="#jadual"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 2.500v4M16 2.500v4"/></svg>Jadual</a>
        <button type="button" data-bot aria-haspopup="dialog"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="10.500" cy="10.500" r="6.500"/><path d="M15.500 15.500 21 21"/></svg>Tanya Ai</button>
        <a href="{{ $wasap }}" target="_blank" rel="noopener">{!! $ikonWasap !!}WhatsApp</a>
        <a href="{{ route('login') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.500-6 8-6s8 2 8 6"/></svg>Log masuk</a>
    </nav>

    <dialog class="poster" aria-labelledby="poster-tajuk">
        <div>
            <h2 id="poster-tajuk">Yuran tuisyen {{ $sesi }}</h2>
            <button type="button" class="ikon-butang" style="display:grid" data-tutup aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
        </div>
        <img src="{{ asset('images/jadual') }}" alt="Poster yuran sekolah rendah dan menengah. Butiran yang sama ada di senarai kelas." width="852" height="854" loading="lazy">
    </dialog>

    @include('components.bot-kelas')

    <script>
    (() => {
        // Pilih kelas: penanda bergerak, butiran bertukar
        const KELAS = @json($kelas);
        const pilih = document.querySelector('[data-pilih]');
        const penanda = pilih.querySelector('.penanda');
        pilih.addEventListener('change', (e) => {
            const i = Number(e.target.value);
            penanda.style.transform = `translate(${(i % 2) * 100}%, ${Math.floor(i / 2) * 100}%)`;
            pilih.querySelectorAll('[data-isi]').forEach((el) => { el.textContent = KELAS[i][el.dataset.isi]; });
            pilih.querySelector('[data-daftar]').href = KELAS[i].pautan;
        });

        // Tema: kunci yang sama dengan dashboard
        const akar = document.documentElement;
        const tema = document.querySelector('[data-tema]');
        const tanda = () => tema.setAttribute('aria-pressed', akar.classList.contains('dark'));
        tanda();
        tema.onclick = () => {
            const gelap = akar.classList.toggle('dark');
            try { localStorage.setItem('tema', gelap ? 'gelap' : 'cerah'); } catch { /* storan ditutup */ }
            tanda();
        };

        // Tanda hari ini pada jadual (Ahad tiada kelas)
        document.querySelector(`[data-hari="${new Date().getDay()}"]`)?.classList.add('kini');

        // Poster
        const poster = document.querySelector('.poster');
        document.querySelector('[data-poster]').onclick = () => poster.showModal();
        poster.querySelector('[data-tutup]').onclick = () => poster.close();
        poster.onclick = (e) => { if (e.target === poster) poster.close(); };

        document.querySelector('[data-bot]').onclick = () => document.querySelector('.bot-buka').click();

        // Menu bawah ikut bahagian yang sedang dilihat
        const pemerhati = new IntersectionObserver((senarai) => senarai.forEach(({ target, isIntersecting }) => {
            document.querySelector(`.bar a[href="#${target.id}"]`).toggleAttribute('aria-current', isIntersecting);
        }), { rootMargin: '-50% 0px -50% 0px' });
        document.querySelectorAll('[data-bahagian]').forEach((el) => pemerhati.observe(el));
    })();
    </script>
</body>
</html>
