<script setup>
// Kepala ungu di telefon: salam ibu bapa dan kelas paling dekat antara semua anak.
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { faUser } from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import ButangLoceng from '../../../Components/ButangLoceng.vue'
import { bilaKelas, namaPendek } from '../../../composables/kelas.js'

const props = defineProps({ anak: { type: Array, required: true } })

const logo = '/images/logo-pwa.webp'
const pelajar = '/images/pelajar-hero.webp'
const nama = computed(() => namaPendek(usePage().props.auth.user.name))

const terdekat = computed(() => props.anak
    .filter((a) => a.kelasAkanDatang)
    .sort((a, b) => a.kelasAkanDatang.tarikh.localeCompare(b.kelasAkanDatang.tarikh))[0])
</script>

<template>
    <header class="hero relative isolate overflow-hidden px-5 pb-12 pt-[max(env(safe-area-inset-top),16px)] text-white">
        <div class="flex items-center gap-3">
            <img :src="logo" alt="" class="h-12 brightness-0 invert">
            <p class="flex-1 text-sm leading-tight">Pusat Tuisyen<br><span class="text-base font-semibold">Akademik Terbilang</span></p>
            <ButangLoceng class="bg-white/15" />
            <Link href="/profile" aria-label="Profil" class="grid size-11 place-items-center rounded-2xl bg-white/15 transition-transform active:scale-[.94]"><FontAwesomeIcon :icon="faUser" class="text-[18px]" /></Link>
        </div>

        <div class="relative z-10 mt-7 min-h-[176px] w-[56%]">
            <h1 class="text-[1.625rem] font-bold leading-[1.18] tracking-tight">
                Hai, {{ nama }}!
                <template v-if="terdekat">
                    <span class="block">{{ namaPendek(terdekat.nama) }} ada kelas</span>
                    <span class="relative inline-block text-[#FFD84D]">{{ bilaKelas(terdekat.kelasAkanDatang) }}
                        <svg viewBox="0 0 120 10" preserveAspectRatio="none" aria-hidden="true" class="absolute -bottom-2 left-0 h-2.5 w-full"><path class="garis" pathLength="1" d="M3 6.500C34 2.500 78 2.500 117 5" fill="none" stroke="#FFD84D" stroke-width="3.500" stroke-linecap="round" /></svg>
                    </span>
                </template>
                <span v-else class="block text-[#FFD84D]">Jom belajar sama-sama</span>
            </h1>
            <p v-if="terdekat" class="mt-5 text-sm leading-snug text-white/90">
                {{ terdekat.kelas }}<br>{{ terdekat.kelasAkanDatang.masa }}
            </p>
        </div>

        <img :src="pelajar" alt="" class="pelajar absolute -right-4 bottom-0 w-[63%] max-w-[330px]">
        <svg viewBox="0 0 40 40" aria-hidden="true" class="percik absolute left-[52%] top-[40%] w-7"><path d="M33 4l4 12M19 9l12 13M9 23l17 6" stroke="#FFD84D" stroke-width="4" stroke-linecap="round" fill="none" /></svg>
    </header>
</template>

<style scoped>
.hero { background: radial-gradient(120% 90% at 85% 10%, #7E3FD6 0%, transparent 60%), linear-gradient(160deg, #5B1FA8, #3B0F80); }
/* Dua lengkung besar di belakang pelajar */
.hero::before, .hero::after { content: ''; position: absolute; z-index: -1; border-radius: 50%; background: rgba(255, 255, 255, .06); }
.hero::before { width: 420px; height: 420px; right: -170px; top: 40px; }
.hero::after { width: 300px; height: 300px; right: -60px; top: 150px; }
.pelajar { animation: naik .8s cubic-bezier(.2, .9, .3, 1) backwards; }
.garis { stroke-dasharray: 1; animation: lukis .6s ease-out .5s backwards; }
.percik { animation: percik .4s cubic-bezier(.2, .9, .3, 1.4) .7s backwards; }
@keyframes naik { from { transform: translateY(60px); } }
@keyframes lukis { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }
@keyframes percik { from { opacity: 0; transform: scale(.3) rotate(-20deg); } }
@media (prefers-reduced-motion: reduce) { .pelajar, .garis, .percik { animation: none; } }
</style>
