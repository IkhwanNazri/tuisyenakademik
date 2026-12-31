<script setup>
// Kepala ungu di telefon: logo, butang mod gelap, gambar pelajar. Teks datang dari slot (ibu bapa dan guru).
import { ikonBulan, ikonMatahari } from '../../../ikon/biskit.js'
import Ikon from '../../../Components/Ikon.vue'
import { useTema } from '../../../composables/useTema.js'

const { gelap, tukar } = useTema()

const logo = '/images/logo-pwa.webp'
const pelajar = '/images/pelajar-hero.webp'
</script>

<template>
    <header class="hero hero-telefon relative isolate overflow-hidden px-5 pb-11 pt-[max(env(safe-area-inset-top),14px)] text-white">
        <div class="flex items-center gap-3">
            <img :src="logo" alt="" class="h-11 brightness-0 invert">
            <p class="flex-1 text-[13px] leading-tight">Pusat Tuisyen<br><span class="text-[15px] font-semibold">Akademik Terbilang</span></p>
            <slot name="butang" />
            <button type="button" :aria-label="gelap ? 'Mod cerah' : 'Mod gelap'" class="grid size-11 place-items-center rounded-2xl bg-white/15 transition-transform active:scale-[.94]" @click="tukar"><Ikon :ikon="gelap ? ikonMatahari : ikonBulan" class="text-[23px]" /></button>
        </div>

        <div class="relative z-10 mt-4 min-h-[168px] w-[58%]"><slot /></div>

        <img :src="pelajar" alt="" class="pelajar absolute -right-4 bottom-0 w-[58%] max-w-[300px]">
        <svg viewBox="0 0 40 40" aria-hidden="true" class="percik absolute right-[44%] top-[43%] w-6"><path d="M33 4l4 12M19 9l12 13M9 23l17 6" stroke="#FFD84D" stroke-width="4" stroke-linecap="round" fill="none" /></svg>
    </header>
</template>

<style>
/* Untuk isi slot: nama berlatar warna dan garis bawah yang dilukis */
.hero-telefon .sorot { padding: .06em .4em .1em; border-radius: .35em; -webkit-box-decoration-break: clone; box-decoration-break: clone; }
.hero-telefon .garis { stroke-dasharray: 1; animation: hero-lukis .6s ease-out .3s backwards; }
@keyframes hero-lukis { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }
@media (prefers-reduced-motion: reduce) { .hero-telefon .garis { animation: none; } }
</style>

<style scoped>
.hero { background: radial-gradient(120% 90% at 85% 10%, #7E3FD6 0%, transparent 60%), linear-gradient(160deg, #5B1FA8, #3B0F80); }
.hero::before { content: ''; position: absolute; z-index: -1; right: -170px; top: 40px; width: 420px; height: 420px; border-radius: 50%; background: rgba(255, 255, 255, .06); }
.pelajar { animation: naik .8s cubic-bezier(.2, .9, .3, 1) backwards; }
.percik { animation: percik .4s cubic-bezier(.2, .9, .3, 1.4) .7s backwards; }
@keyframes percik { from { opacity: 0; transform: scale(.3) rotate(-20deg); } }
@keyframes naik { from { transform: translateY(60px); } }
@media (prefers-reduced-motion: reduce) { .pelajar, .percik { animation: none; } }
</style>
