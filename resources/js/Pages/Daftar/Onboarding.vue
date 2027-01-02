<script setup>
import { Head, Link } from '@inertiajs/vue3'
import Ikon3D from './Ikon3D.vue'

// Soalan sebelum borang: pelajar lama (tiada yuran pendaftaran) atau pelajar baru
defineProps({
    sesi: { type: Number, required: true },
})

const logo = '/images/logo-pwa.webp'
const gambar = '/images/pelajar-daftar.webp'
const latar = '/images/pantai.webp'

// Bawa sekali kelas yang dia dah pilih kat homepage
const kelas = new URLSearchParams(window.location.search).get('kelas')
const link = (jenis) => `/daftar?jenis=${jenis}` + (kelas ? `&kelas=${encodeURIComponent(kelas)}` : '')
</script>

<template>
    <Head title="Selamat datang" />

    <div class="mula relative isolate flex h-[100dvh] min-h-[34rem] flex-col text-[#1F0F52] lg:grid lg:min-h-[38rem] lg:grid-cols-[minmax(0,28rem)_minmax(0,40rem)] lg:grid-rows-[auto_1fr] lg:justify-center lg:gap-x-12 lg:px-10">
        <!-- Latar sekolah -->
        <img :src="latar" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover">

        <header class="flex items-center gap-3 px-4 pt-3 lg:col-span-2 lg:-mx-4 lg:w-screen lg:justify-self-center lg:px-6 lg:pt-6">
            <a href="/" class="balik squircle grid size-11 shrink-0 place-items-center" aria-label="Kembali ke laman utama">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="size-5" aria-hidden="true"><path d="m15 5-7 7 7 7" /></svg>
            </a>
            <img :src="logo" alt="" class="h-11">
            <span class="text-sm font-semibold leading-tight">Pusat Tuisyen<br>Akademik Terbilang</span>
        </header>

        <div class="kad squircle contents lg:col-start-1 lg:row-start-2 lg:block lg:self-center">
            <div class="tajuk px-6 pt-6 lg:px-0 lg:pt-0">
                <h1 class="whitespace-nowrap text-[2.5rem] font-bold leading-[1.1] tracking-[-.035em] max-[359px]:text-[2rem] lg:text-[2.75rem]">Selamat datang</h1>
                <p class="mt-2 lg:mt-3"><span class="sesi inline-block rounded-lg bg-[#FFD02B] px-2.5 py-0.5 font-semibold lg:bg-transparent lg:px-0 lg:font-normal lg:text-lg lg:text-[#6B4FC0]">Pendaftaran sesi {{ sesi }}</span></p>
            </div>

            <main class="panel relative order-2 px-5 pt-7 lg:px-0">

                <h2 class="text-balance text-[1.1875rem] font-semibold leading-snug lg:text-xl">Adakah pelajar berdaftar dengan pusat tuisyen pada tahun 2026?</h2>
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <Link :href="link('lama')" class="pilihan squircle ya">
                        <span class="label lg:hidden">Pelajar lama</span>
                        <span class="besar">Ya</span>
                        <Ikon3D nama="piala" class="hiasan lg:hidden" />
                    </Link>
                    <Link :href="link('baru')" class="pilihan squircle baru">
                        <span class="label lg:hidden">Pelajar baru</span>
                        <span class="besar">Baru Daftar</span>
                        <span class="lencana lg:hidden">Kali pertama</span>
                        <Ikon3D nama="buku" class="hiasan lg:hidden" />
                    </Link>
                </div>
            </main>
        </div>

        <!-- Gambar berdiri atas panel: bahagian pinggang yang terpotong tersorok di belakang kaca -->
        <div class="foto relative order-1 min-h-0 flex-1 overflow-hidden lg:col-start-2 lg:row-start-2 lg:flex lg:flex-col lg:justify-end">
            <p class="slogan hidden text-center font-bold lg:mb-[13dvh] lg:block">
                <span class="block text-3xl text-[#43209C] xl:text-4xl">Belajar Bersama</span>
                <span class="block text-5xl leading-tight tracking-[-.03em] xl:text-6xl">Akademik
                    <span class="relative inline-block">Terbilang<svg class="coret absolute -bottom-2 left-0 h-4 w-full" viewBox="0 0 200 16" preserveAspectRatio="none" fill="none" stroke="#FFC400" stroke-linecap="round" aria-hidden="true"><path pathLength="1" stroke-width="6" d="M4 9C60 3 130 2 196 7" /><path pathLength="1" stroke-width="3" d="M30 14c40-3 90-4 130-2" /></svg></span>
                </span>
            </p>
            <img :src="gambar" alt="Dua pelajar memegang buku" width="840" height="560" class="pelajar absolute bottom-0 left-[-9%] h-full w-[118%] max-w-none object-contain object-bottom lg:static lg:h-auto lg:max-h-[62%] lg:w-full">
        </div>
    </div>
</template>

<style scoped>
.mula { font-family: 'Poppins', system-ui, sans-serif; background: #2C0F78; }

.squircle { border-radius: var(--jejari, 18px); }
@supports (corner-shape: squircle) {
    .squircle { border-radius: calc(var(--jejari, 18px) * 1.8); corner-shape: squircle; }
}

.balik { --jejari: 14px; background: rgba(255, 255, 255, .72); box-shadow: 0 6px 16px -10px rgba(31, 15, 82, .55); transition: transform .3s cubic-bezier(.34, 1.56, .64, 1); }

/* Satu permukaan kaca sahaja */
.panel {
    z-index: 1;
    margin-top: -3rem; /* kad naik menutup sedikit bahagian bawah gambar */
    padding-bottom: max(1.25rem, env(safe-area-inset-bottom));
    border-radius: 32px 32px 0 0;
    background: rgba(244, 240, 255, .9);
    backdrop-filter: blur(24px) saturate(180%);
    color: #1F0F52;
}
@supports (corner-shape: squircle) { .panel { border-radius: 52px 52px 0 0; corner-shape: squircle squircle round round; } }

.pilihan {
    position: relative; overflow: hidden; display: flex; min-height: clamp(5rem, 20dvh, 11rem); align-items: center; justify-content: center;
    font-size: 1.375rem; font-weight: 700; text-align: center;
    animation: timbul .5s cubic-bezier(.34, 1.56, .64, 1) backwards;
    transition: transform .3s cubic-bezier(.34, 1.56, .64, 1), filter .15s;
}
/* Kilat: separuh atas lebih terang, tepi bawah lebih dalam */
.ya {
    color: #24104F; animation-delay: .4s;
    background: linear-gradient(180deg, #FFF0A3 0%, #FFDB45 48%, #FFC914 52%, #FFBE00 100%);
    box-shadow: inset 0 2px 0 rgba(255, 255, 255, .9), inset 0 -4px 6px rgba(181, 116, 0, .4), 0 10px 18px -8px rgba(190, 125, 0, .75);
}
.baru {
    color: #fff; animation-delay: .5s;
    background: linear-gradient(180deg, #9169F0 0%, #6C3FD6 48%, #5828C4 52%, #43189F 100%);
    box-shadow: inset 0 2px 0 rgba(255, 255, 255, .5), inset 0 -4px 6px rgba(20, 0, 80, .45), 0 10px 18px -8px rgba(45, 16, 120, .8);
}
/* Cahaya melintas sekali-sekala */
.pilihan::after {
    content: ''; position: absolute; inset: 0; pointer-events: none;
    background: linear-gradient(105deg, transparent 38%, rgba(255, 255, 255, .55) 50%, transparent 62%);
    translate: -100% 0; animation: lintas 4.5s ease-in-out 1.4s infinite;
}
.baru::after { animation-delay: 1.65s; opacity: .6; }
@media (hover: hover) { .pilihan:hover { transform: translateY(-3px); filter: brightness(1.07); } }
.pilihan:active, .balik:active { transform: scale(.94); transition-duration: .08s; }
.pilihan:focus-visible, .balik:focus-visible { outline: 3px solid #8B5CF6; outline-offset: 3px; }

/* Telefon: kad lembut, tajuk di atas kiri, lencana, gambar ikon di sudut */
@media (max-width: 1023px) {
    .pilihan { --jejari: 22px; flex-direction: column; align-items: flex-start; justify-content: flex-start; min-height: clamp(8rem, 20dvh, 11rem); padding: 1rem; text-align: left; color: #1F0F52; }
    .pilihan.ya { background: linear-gradient(165deg, #F1EBFF, #D6C6FF); box-shadow: inset 0 1.5px 0 #fff, 0 14px 22px -14px rgba(67, 32, 156, .7); }
    .pilihan.baru { background: linear-gradient(165deg, #E9F9EE, #C3EBD0); box-shadow: inset 0 1.5px 0 #fff, 0 14px 22px -14px rgba(20, 110, 60, .65); }
    .pilihan::after { display: none; }
    .label { font-size: .875rem; font-weight: 500; color: #51477A; }
    .besar { position: relative; z-index: 1; font-size: 1.75rem; line-height: 1.1; letter-spacing: -.02em; }
    .ya .besar { font-size: 2.25rem; }
    .lencana { position: relative; z-index: 1; margin-top: .5rem; border-radius: 999px; padding: .125rem .625rem; font-size: .75rem; font-weight: 600; }
    .baru .lencana { background: #176B3A; color: #fff; }
    .hiasan { position: absolute; right: .25rem; bottom: .25rem; width: 5.25rem; height: 5.25rem; filter: drop-shadow(0 8px 8px rgba(31, 15, 82, .25)); }
}
/* Telefon sempit: kad lebih tinggi dan ikon kecil, supaya ikon duduk di bawah tulisan */
@media (max-width: 389px) { .pilihan { min-height: 12rem; } .hiasan { width: 3.5rem; height: 3.5rem; } }
@media (max-width: 359px) { .pilihan .besar { font-size: 1.375rem; } }

/* Desktop: tajuk hingga butang dalam satu kad putih, gambar berdiri di tepi bawah skrin */
@media (min-width: 1024px) {
    header { max-width: 100vw; }
    .kad { --jejari: 32px; margin-bottom: 3rem; padding: 2.5rem; background: #fff; color: #1F0F52; box-shadow: 0 30px 60px -30px rgba(8, 0, 45, .7); animation: naik .6s cubic-bezier(.2, .8, .2, 1) backwards; }
    .tajuk { animation: none; }
    .pilihan { min-height: 4.25rem; font-size: 1.125rem; }
    .panel { margin-top: 2rem; padding-bottom: 0; background: none; backdrop-filter: none; border-radius: 0; }
}

.slogan { text-shadow: 0 0 18px rgba(255, 255, 255, .9); animation: naik .6s cubic-bezier(.2, .8, .2, 1) .25s backwards; }
.sesi { animation: pudar .8s ease-out .45s backwards; }
@keyframes pudar { from { opacity: 0; } }
.coret path { stroke-dasharray: 1; animation: coret .6s ease-out .8s backwards; }
@keyframes coret { from { stroke-dashoffset: 1; opacity: 0; } }

/* Masuk: tajuk, gambar, panel, kemudian butang melantun. Gambar "bernafas" perlahan dari bawah. */
.tajuk { animation: naik .6s cubic-bezier(.2, .8, .2, 1) backwards; }
.pelajar { transform-origin: 50% 100%; animation: muncul .7s cubic-bezier(.34, 1.4, .64, 1) .15s backwards, nafas 4s ease-in-out 1s infinite; }
@media (max-width: 1023px) { .panel { animation: panel .55s cubic-bezier(.2, .8, .2, 1) backwards; } }
@keyframes panel { from { translate: 0 100%; } }
@keyframes naik { from { opacity: 0; translate: 0 18px; } }
@keyframes muncul { from { opacity: 0; translate: 0 60px; } }
@keyframes nafas { 50% { scale: 1.025; } }
@keyframes timbul { from { opacity: 0; scale: .7; } }
@keyframes lintas { 0% { translate: -100% 0; } 28%, 100% { translate: 100% 0; } }

@media (prefers-reduced-motion: reduce) {
    .coret path, .kad, .tajuk, .slogan, .sesi, .pelajar, .panel, .pilihan, .pilihan::after { animation: none; }
    .pilihan:hover, .pilihan:active, .balik:active { transform: none; }
}
@media (prefers-reduced-transparency: reduce) and (max-width: 1023px) { .panel { background: #F4F0FF; backdrop-filter: none; } }
</style>
