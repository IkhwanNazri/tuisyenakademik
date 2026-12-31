@php
    $sesi = config('pakej.sesi');
    $wasap = 'https://wa.me/'.config('pusat.telefon_admin').'?text=Infotuisyen';
    $peta = 'https://www.google.com/maps/search/?api=1&query=Pusat+Tuisyen+Akademik+Terbilang+Tanjong+Karang';
    $minggu = ['Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat', 'Sabtu'];

    // Rupa setiap kelas: ikon, warna jubin, warna cahaya kad
    $rupa = [
        'Kelas Membaca' => ['buku', 'kuning', '#F59E0B'],
        'Tahun 3 & 4' => ['pensel', 'hijau', '#10B981'],
        'Tahun 5 & 6' => ['kalkulator', 'ungu', '#8B5CF6'],
        'Tingkatan 1' => ['kelalang', 'biru', '#3B82F6'],
        'Tingkatan 2 & 3' => ['graduan', 'jambu', '#EC4899'],
        'Tingkatan 4 & 5' => ['piala', 'merah', '#F43F5E'],
    ];
@endphp
<!DOCTYPE html>
<html lang="ms">
<head>
    <script>try{if(localStorage.getItem('tema')==='gelap')document.documentElement.classList.add('dark')}catch(e){}</script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Pusat Tuisyen Akademik Terbilang, Tanjong Karang</title>
    <meta name="description" content="Tuisyen Tahun 3 hingga Tingkatan 5 dan Kelas Membaca di Tanjong Karang. Lihat jadual, yuran dan daftar terus dari telefon.">
    <meta name="google-site-verification" content="91QjRmcCyKwsj1Vywvpa1Tzf5xbytaH2WVSJHnoewSo">
    <meta property="og:title" content="Pusat Tuisyen Akademik Terbilang">
    <meta property="og:description" content="Lihat jadual, yuran dan daftar terus dari telefon.">
    <meta property="og:image" content="{{ asset('images/logo-pwa.png') }}">
    <link rel="icon" href="/images/logo-pwa.webp">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
    @vite(['resources/css/rumah.css', 'resources/js/rumah.js'])
</head>
<body>
    <a href="#kelas" class="langkau">Terus ke senarai kelas</a>

    <header class="kepala">
        <a href="/" class="jenama"><img src="/images/logo-pwa.webp" alt="" width="40" height="40"><span>Akademik Terbilang</span></a>
        <nav aria-label="Menu utama">
            <a href="#kelas">Kelas</a>
            <a href="#ibubapa">Untuk ibu bapa</a>
            <a href="#lokasi">Lokasi</a>
        </nav>
        <div class="kepala-kanan">
            <button type="button" class="butang-tema" data-tema aria-label="Tukar mod cerah atau gelap"><x-ikon nama="bulan" class="cerah" /><x-ikon nama="matahari" class="gelap" /></button>
            <a href="/login" class="butang kaca masuk">Log masuk</a>
            <a href="/daftar" class="butang utama">Daftar</a>
        </div>
    </header>

    <main>
        {{-- ================= PEMBUKA ================= --}}
        <section class="pembuka">
            <div class="kata">
                <h1>Belajar lebih pintar, bukan lebih keras.</h1>
                <p>Tuisyen Tahun 3 hingga Tingkatan 5 dan Kelas Membaca di Tanjong Karang. Daftar, bayar dan pantau kehadiran anak dari telefon.</p>
                <div class="barisan">
                    <a href="/daftar" class="butang utama besar">Daftar sekarang</a>
                    <a href="#kelas" class="butang kaca besar">Lihat kelas</a>
                </div>
            </div>

            {{-- Kad pelajar sebenar: diimbas, kemudian notis sampai. Tekan kad untuk ulang. --}}
            <div class="pentas" data-pentas>
                <div class="susun" data-condong>
                    <div class="kad-belakang" aria-hidden="true"></div>
                    <button type="button" class="kad-pelajar" data-imbas aria-label="Contoh kad pelajar. Tekan untuk lihat imbasan kehadiran.">
                        <span class="kad-kepala"><img src="/images/logo-pwa.webp" alt="" width="44" height="44"><span>Pusat Tuisyen<br>Akademik Terbilang</span></span>
                        <span class="kad-isi">
                            <span><b>Ali bin Ahmad</b><em>Tahun 5 & 6</em><small>Contoh kad pelajar</small></span>
                            <span class="kad-qr" data-qr></span>
                        </span>
                        <span class="sinar" aria-hidden="true"></span>
                    </button>
                    <p class="notis satu"><x-ikon-hias nama="semak" tema="hijau" /><span><b>Ali hadir</b>Khamis, 8.02 malam</span></p>
                    <p class="notis dua"><x-ikon-hias nama="resit" tema="ungu" /><span><b>Yuran Januari dibayar</b>RM120, resit sedia</span></p>
                </div>
            </div>
        </section>

        {{-- ================= KELAS ================= --}}
        <section id="kelas" class="bahagian">
            <div class="tajuk">
                <div>
                    <h2>Kelas dan yuran</h2>
                    <p>Sesi {{ $sesi }}. Pendaftaran RM30, sekali sahaja.</p>
                </div>
                <div class="suis" role="tablist" aria-label="Paparan kelas" data-suis>
                    <span class="suis-penanda" aria-hidden="true"></span>
                    <button type="button" role="tab" id="tab-kad" aria-controls="panel-kad" aria-selected="true">Kelas</button>
                    <button type="button" role="tab" id="tab-jadual" aria-controls="panel-jadual" aria-selected="false" tabindex="-1">Jadual minggu</button>
                </div>
            </div>

            <div id="panel-kad" role="tabpanel" aria-labelledby="tab-kad" class="grid-kelas">
                @foreach (config('pakej.kelas') as $k)
                    @php([$ikon, $tema, $cahaya] = $rupa[$k['nama']] ?? ['buku', 'ungu', '#8B5CF6'])
                    <article class="kad-kelas" style="--cahaya: {{ $cahaya }}" data-cahaya>
                        <div class="kelas-atas">
                            <x-ikon-hias :nama="$ikon" :tema="$tema" />
                            <p class="harga"><b>RM{{ $k['yuran'] }}</b> sebulan</p>
                        </div>
                        <h3>{{ $k['nama'] }}</h3>
                        <p class="subjek">{{ $k['subjek'] ?? '' }}</p>
                        <p class="hari" aria-hidden="true">
                            @foreach ($minggu as $h)<span @class(['ada' => in_array($h, $k['hari'])])>{{ mb_substr($h, 0, 3) }}</span>@endforeach
                        </p>
                        <p class="masa"><span class="sr">{{ implode(' dan ', $k['hari']) }}, </span>{{ $k['masa'] }}</p>
                        <div class="kelas-bawah">
                            <p>Buku dan modul RM{{ $k['modul'] }}</p>
                            <a href="/daftar?kelas={{ urlencode($k['nama']) }}" class="butang putih" aria-label="Daftar {{ $k['nama'] }}">Daftar</a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="panel-jadual" role="tabpanel" aria-labelledby="tab-jadual" class="jadual" hidden>
                @foreach ($minggu as $h)
                    <section>
                        <h3>{{ $h }}</h3>
                        @forelse (collect(config('pakej.kelas'))->filter(fn ($k) => in_array($h, $k['hari'])) as $k)
                            @php([$ikon, $tema] = $rupa[$k['nama']] ?? ['buku', 'ungu'])
                            <a href="/daftar?kelas={{ urlencode($k['nama']) }}"><x-ikon-hias :nama="$ikon" :tema="$tema" /><span><b>{{ $k['nama'] }}</b>{{ $k['masa'] }}</span></a>
                        @empty
                            <p>Tiada kelas</p>
                        @endforelse
                    </section>
                @endforeach
            </div>
        </section>

        {{-- ================= IBU BAPA ================= --}}
        <section id="ibubapa" class="bahagian">
            <div class="tajuk"><div><h2>Mak ayah nampak semuanya</h2><p>Satu akaun, semua anak.</p></div></div>
            <div class="bento">
                <article class="b-hadir">
                    <div><h3>Tahu bila anak sampai</h3><p>Cikgu imbas kad pelajar di pintu kelas. Masa sampai terus keluar di telefon anda.</p></div>
                    <ul aria-label="Contoh kehadiran">
                        <li><x-ikon-hias nama="semak" tema="hijau" /><b>Khamis</b><span>8.02 malam</span></li>
                        <li><x-ikon-hias nama="semak" tema="hijau" /><b>Jumaat</b><span>7.56 malam</span></li>
                        <li><x-ikon-hias nama="semak" tema="hijau" /><b>Khamis</b><span>8.00 malam</span></li>
                    </ul>
                </article>
                <article class="b-bayar">
                    <x-ikon-hias nama="telefon" tema="hijau" />
                    <h3>Bayar dari telefon</h3>
                    <p>FPX atau DuitNow QR. Boleh bayar separuh dahulu, dan resit keluar terus.</p>
                </article>
                <article class="b-anak">
                    <x-ikon-hias nama="keluarga" tema="jambu" />
                    <h3>Dua anak, satu akaun</h3>
                    <p>Tukar nama untuk lihat jadual, yuran dan kehadiran setiap anak.</p>
                </article>
            </div>
        </section>

        {{-- ================= CARA DAFTAR ================= --}}
        <section class="bahagian">
            <div class="tajuk"><div><h2>Daftar dalam tiga langkah</h2></div></div>
            <ol class="langkah">
                <li><x-ikon-hias nama="kelas" tema="biru" /><h3>Pilih kelas</h3><p>Lihat jadual dan yuran, pilih yang sesuai.</p></li>
                <li><x-ikon-hias nama="resit" tema="ungu" /><h3>Isi borang dan bayar</h3><p>Bayar guna FPX atau DuitNow QR. Akaun anda terus sedia.</p></li>
                <li><x-ikon-hias nama="kad" tema="kuning" /><h3>Datang ke kelas</h3><p>Anak dapat kad pelajar untuk diimbas setiap kali hadir.</p></li>
            </ol>
        </section>

        {{-- ================= PENUTUP ================= --}}
        <section id="lokasi" class="penutup">
            <svg class="bintang" viewBox="0 0 200 200" aria-hidden="true"><polygon points="100.0,4.0 128.1,32.1 167.9,32.1 167.9,71.9 196.0,100.0 167.9,128.1 167.9,167.9 128.1,167.9 100.0,196.0 71.9,167.9 32.1,167.9 32.1,128.1 4.0,100.0 32.1,71.9 32.1,32.1 71.9,32.1" /><polygon points="100.0,4.0 128.1,32.1 167.9,32.1 167.9,71.9 196.0,100.0 167.9,128.1 167.9,167.9 128.1,167.9 100.0,196.0 71.9,167.9 32.1,167.9 32.1,128.1 4.0,100.0 32.1,71.9 32.1,32.1 71.9,32.1" transform="translate(27 27) scale(.73)" /></svg>
            <h2>Jumpa di Tanjong Karang</h2>
            <p>Datang tengok kelas dahulu, atau tanya kami di WhatsApp.</p>
            <div class="barisan">
                <a href="{{ $peta }}" target="_blank" rel="noopener" class="butang putih besar"><x-ikon nama="lokasi" />Buka peta</a>
                <a href="{{ $wasap }}" target="_blank" rel="noopener" class="butang garis besar">Tanya di WhatsApp</a>
            </div>
        </section>
    </main>

    <footer class="kaki">
        <p>© {{ now()->year }} Pusat Tuisyen Akademik Terbilang</p>
        <p><a href="/login">Log masuk</a><a href="/daftar">Daftar</a></p>
    </footer>

    {{-- Nav bawah telefon: gaya sama dengan nav ibu bapa di dashboard --}}
    <nav class="nav-bawah" aria-label="Menu bawah">
        <a href="#kelas" data-buka="tab-kad"><x-ikon nama="kelas" />Kelas</a>
        <a href="#kelas" data-buka="tab-jadual"><x-ikon nama="kalendar" />Jadual</a>
        <a href="/daftar" class="tonjol"><x-ikon nama="kad" />Daftar</a>
        <a href="/login"><x-ikon nama="masuk" />Log masuk</a>
    </nav>

    <a href="{{ $wasap }}" target="_blank" rel="noopener" class="wasap" aria-label="Tanya di WhatsApp">
        <svg viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M380.900 97.100C339 55.100 283.200 32 223.900 32c-122.400 0-222 99.600-222 222 0 39.100 10.200 77.300 29.600 111L0 480l117.700-30.900c32.400 17.700 68.900 27 106.100 27h.1c122.300 0 224.100-99.600 224.100-222 0-59.300-25.200-115-67.100-157zm-157 341.600c-33.200 0-65.700-8.900-94-25.700l-6.700-4-69.800 18.300L72 359.200l-4.400-7c-18.500-29.400-28.200-63.300-28.200-98.200 0-101.700 82.800-184.500 184.600-184.500 49.300 0 95.600 19.200 130.400 54.100 34.800 34.900 56.200 81.200 56.100 130.500 0 101.800-84.900 184.600-186.600 184.600zm101.200-138.200c-5.500-2.800-32.800-16.200-37.900-18-5.100-1.900-8.800-2.800-12.500 2.800-3.700 5.600-14.300 18-17.600 21.800-3.200 3.700-6.500 4.200-12 1.400-32.600-16.300-54-29.100-75.500-66-5.700-9.800 5.700-9.100 16.300-30.300 1.800-3.700.9-6.900-.5-9.700-1.400-2.800-12.500-30.100-17.100-41.200-4.500-10.800-9.100-9.300-12.500-9.500-3.200-.2-6.900-.2-10.600-.2-3.700 0-9.700 1.400-14.800 6.900-5.100 5.600-19.400 19-19.400 46.300 0 27.300 19.900 53.700 22.600 57.400 2.800 3.700 39.100 59.700 94.800 83.800 35.200 15.200 49 16.500 66.600 13.900 10.700-1.600 32.800-13.400 37.400-26.400 4.600-13 4.600-24.100 3.200-26.400-1.300-2.500-5-3.900-10.500-6.600z"/></svg>
    </a>
    @include('components.bot-kelas')
</body>
</html>
