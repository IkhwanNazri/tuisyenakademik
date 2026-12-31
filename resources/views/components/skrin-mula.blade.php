{{--
    Skrin mula (splash) dan tanda memuat.
    - Kali pertama app dibuka: logo dilukis, kemudian halaman muncul.
    - Muat penuh selepas itu: skrin ungu hanya keluar jika lambat.
    - #memuat: bila bertukar halaman lebih 0.35 saat.
    Ditutup oleh resources/js/skrinMula.js. CSS di sini supaya keluar sebelum fail lain siap dimuat.
--}}
<style>
    #splash { position: fixed; inset: 0; z-index: 9999; display: grid; place-content: center; justify-items: center; gap: 20px; background: radial-gradient(90% 60% at 80% 8%, #7E3FD6, transparent 65%), linear-gradient(165deg, #5B1FA8, #3B0F80); color: #fff; text-align: center; transition: opacity .35s ease, transform .45s cubic-bezier(.5, 0, .2, 1); }
    #splash svg { width: 132px; height: 132px; }
    #splash .bintang { stroke-dasharray: 1; animation: lukis-bintang .8s cubic-bezier(.6, 0, .2, 1) backwards; }
    #splash .huruf { transform-origin: 50% 50%; transform-box: fill-box; animation: huruf-masuk .5s .45s cubic-bezier(.3, 1.5, .5, 1) backwards; }
    #splash p { margin: 0; font: 400 17px/1.35 Poppins, system-ui, sans-serif; animation: nama-masuk .45s .65s ease-out backwards; }
    #splash b { display: block; font-size: 23px; font-weight: 700; letter-spacing: -.01em; }
    #splash.tutup { opacity: 0; transform: scale(1.06); pointer-events: none; }
    .splash-cepat #splash { animation: muncul-lambat .2s .5s backwards; }
    .splash-cepat #splash p { display: none; }
    .splash-cepat #splash .bintang, #memuat .bintang { stroke-dasharray: .72 .28; animation: pusing-bintang 1.1s linear infinite; }
    .splash-cepat #splash .huruf { animation: none; }
    /* Animasi halaman menunggu splash habis */
    .splash-buka:not(.splash-cepat) #app * { animation-play-state: paused !important; }

    #memuat { position: fixed; left: 50%; top: 50%; z-index: 9998; width: 92px; height: 92px; margin: -46px; display: grid; place-items: center; border-radius: 28px; background: #4A1A96; color: #fff; box-shadow: 0 18px 40px -14px rgba(46, 12, 105, .7); opacity: 0; visibility: hidden; transform: scale(.85); transition: opacity .18s, transform .25s cubic-bezier(.3, 1.4, .5, 1), visibility .18s; pointer-events: none; }
    #memuat.papar { opacity: 1; visibility: visible; transform: none; }
    #memuat svg { width: 62px; height: 62px; }
    #memuat:not(.papar) .bintang { animation-play-state: paused; }

    @keyframes lukis-bintang { from { stroke-dashoffset: 1; } }
    @keyframes pusing-bintang { to { stroke-dashoffset: -1; } }
    @keyframes huruf-masuk { from { opacity: 0; transform: scale(.6); } }
    @keyframes nama-masuk { from { opacity: 0; transform: translateY(10px); } }
    @keyframes muncul-lambat { from { opacity: 0; } }
    @media (prefers-reduced-motion: reduce) {
        #splash .bintang, #splash .huruf, #splash p { animation: none; }
        #splash.tutup, #memuat { transform: none; }
        #memuat .bintang, .splash-cepat #splash .bintang { animation-duration: 3s; }
    }
</style>
<script>
    (function (h) {
        h.classList.add('splash-buka')
        try { if (sessionStorage.getItem('splash')) h.classList.add('splash-cepat'); sessionStorage.setItem('splash', '1') } catch (e) {}
    })(document.documentElement)
</script>
<div id="splash" role="status" aria-label="Memuatkan">
    <x-logo-bintang />
    <p>Pusat Tuisyen<b>Akademik Terbilang</b></p>
</div>
<div id="memuat" role="status" aria-live="polite"><x-logo-bintang /></div>
<noscript><style>#splash { display: none; }</style></noscript>
