<script setup>
/** Prestasi di telefon: api kehadiran, jam belajar, purata, markah subjek dan lencana. */
import { computed } from 'vue'
import Ikon from '../../Components/Ikon.vue'
import IkonHias from '../../Components/IkonHias.vue'
import NomborAnak from '../../Components/NomborAnak.vue'
import ApiStreak from './ApiStreak.vue'
import JejakKelas from './JejakKelas.vue'
import Lencana from './Lencana.vue'
import { ikonBuku, ikonBukuBuka, ikonHuruf, ikonKira, ikonPiala, ikonSains, ikonTugu } from '../../ikon/biskit.js'
import { dariKunci, namaPendek } from '../../composables/kelas.js'

const props = defineProps({
    anak: { type: Array, required: true },
    semasa: { type: Object, required: true }, // anak yang dipilih
    jam: { type: String, required: true }, // jumlah jam belajar, contoh "18j 30m"
})
const dipilih = defineModel({ type: Number })

const p = computed(() => props.semasa.prestasi)
const hadir = computed(() => p.value.kelasTerkini.filter((k) => k.status === 'hadir').length)
const sudahLepas = computed(() => p.value.kelasTerkini.filter((k) => k.status !== 'akan').length)

const jamTertinggi = computed(() => Math.max(1, ...p.value.jamBulanan.map((b) => b.jam)))
const bulan = (b) => dariKunci(`${b}-01`).toLocaleDateString('ms-MY', { month: 'short' })

const SUBJEK = {
    Matematik: { ikon: ikonKira, tema: 'biru' },
    Sains: { ikon: ikonSains, tema: 'hijau' },
    'Bahasa Melayu': { ikon: ikonBukuBuka, tema: 'kuning' },
    'Bahasa Inggeris': { ikon: ikonHuruf, tema: 'jambu' },
    Sejarah: { ikon: ikonTugu, tema: 'merah' },
}
const hiasan = (subjek) => SUBJEK[subjek] ?? { ikon: ikonBuku, tema: 'ungu' }
</script>

<template>
    <div class="prestasi min-h-full px-4 pb-32 pt-[max(env(safe-area-inset-top),20px)] text-[#2A2440] dark:text-[#EEEBFA]">
        <header class="flex min-h-12 items-center justify-between gap-3 text-white">
            <div class="min-w-0">
                <h1 class="text-[28px] font-bold leading-tight tracking-tight">Prestasi</h1>
                <p class="text-[15px]">{{ namaPendek(semasa.nama) }}, {{ semasa.kelas }}</p>
            </div>
            <NomborAnak v-model="dipilih" :anak="anak" />
        </header>

        <div :key="dipilih" class="isi mt-5 space-y-3">
            <section class="kad-kilat px-4 pb-5 pt-6 text-center">
                <ApiStreak :bilangan="p.streak" />
                <h2 class="mt-3 text-xl font-bold tracking-tight">{{ p.streak ? `${p.streak} kelas berturut-turut` : 'Belum ada kelas berturut' }}</h2>
                <p class="mb-5 text-sm text-[#5F5A75] dark:text-[#B4AFCA]">{{ sudahLepas ? `Hadir ${hadir} daripada ${sudahLepas} kelas terakhir` : 'Api menyala selepas kelas pertama' }}</p>
                <JejakKelas :kelas="p.kelasTerkini" />
            </section>

            <div class="grid grid-cols-2 gap-3">
                <section class="kad-kilat flex flex-col p-4">
                    <h2 class="font-semibold">Masa belajar</h2>
                    <p class="text-xl font-bold leading-tight tabular-nums">{{ jam }}</p>
                    <ol class="mt-3 flex flex-1 items-end gap-1.5" aria-label="Jam belajar setiap bulan">
                        <li v-for="(b, i) in p.jamBulanan" :key="b.bulan" class="flex min-w-0 flex-1 flex-col items-center gap-1 text-[11px]">
                            <span class="tiang w-full rounded-md" :class="!b.jam && 'tiang-kosong'" :style="{ height: `${Math.max(6, (b.jam / jamTertinggi) * 64)}px`, '--i': i }"></span>
                            <span aria-hidden="true">{{ bulan(b.bulan).charAt(0) }}</span><span class="sr-only">{{ bulan(b.bulan) }}: {{ b.jam }} jam</span>
                        </li>
                    </ol>
                </section>

                <section class="kad-kilat p-4 text-center">
                    <div class="relative mx-auto size-[92px]">
                        <svg viewBox="0 0 100 100" class="size-full -rotate-90" aria-hidden="true">
                            <circle cx="50" cy="50" r="42" fill="none" stroke-width="12" class="stroke-[#DDF3E6] dark:stroke-white/10" />
                            <circle v-if="p.purata" cx="50" cy="50" r="42" fill="none" stroke="#1FA35B" stroke-width="12" stroke-linecap="round" pathLength="100" :stroke-dasharray="`${p.purata} 100`" class="cincin" />
                        </svg>
                        <Ikon :ikon="ikonPiala" class="absolute inset-0 m-auto text-[34px] text-[#157A41] dark:text-emerald-300" />
                    </div>
                    <h2 class="mt-2 font-semibold leading-tight">{{ p.tahap ?? 'Belum ada markah' }}</h2>
                    <p v-if="p.purata !== null" class="text-sm text-[#5F5A75] dark:text-[#B4AFCA]">Purata {{ p.purata }}%<br>Tempat {{ p.kedudukan.nombor }} / {{ p.kedudukan.daripada }}</p>
                </section>
            </div>

            <h2 class="px-1 pt-3 text-lg font-bold tracking-tight">Markah subjek</h2>
            <p v-if="!p.subjek.length" class="kad-kilat p-5 text-sm">Markah keluar di sini selepas ujian pertama.</p>
            <ul v-else class="space-y-2.5">
                <li v-for="(s, i) in p.subjek" :key="s.subjek" class="kad-kilat flex items-center gap-3 p-3.5">
                    <IkonHias v-bind="hiasan(s.subjek)" :saiz="44" />
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold leading-tight">{{ s.subjek }}</p>
                        <p class="text-[13px] text-[#5F5A75] dark:text-[#B4AFCA]">{{ s.ujian }}</p>
                        <div class="ruas mt-1.5 h-2.5 bg-[#E4E9F4] dark:bg-white/15"><div class="ruas-isi h-full" :style="{ width: `${s.markah}%`, '--i': i }"></div></div>
                    </div>
                    <span class="markah grid min-w-[3.25rem] place-items-center py-2 text-[17px] font-bold tabular-nums">{{ s.markah }}</span>
                </li>
            </ul>

            <h2 class="px-1 pt-3 text-lg font-bold tracking-tight">Lencana</h2>
            <section class="kad-kilat grid grid-cols-2 gap-x-2 gap-y-5 p-5"><Lencana v-for="l in p.lencana" :key="l.kunci" :lencana="l" /></section>
        </div>
    </div>
</template>

<style scoped>
/* Ungu berkilat di atas, pudar ke latar cerah */
.prestasi { background: radial-gradient(70% 180px at 80% 0, rgba(255, 255, 255, .35), transparent), linear-gradient(180deg, #5B21B6, #7C4BDB 150px, #F3EDFD 400px); }
.dark .prestasi { background: linear-gradient(180deg, #4C1D95, #0F0E17 380px); }

.tiang { background: linear-gradient(180deg, #FFC46B, #F07F13); box-shadow: inset 0 2px 1px rgba(255, 255, 255, .6); transform-origin: bottom; animation: naik .6s cubic-bezier(.2, .9, .3, 1) calc(var(--i) * 50ms) backwards; }
.tiang-kosong { background: #EDE6F3; box-shadow: none; }
.dark .tiang-kosong { background: #3A3452; }
.cincin { animation: pusing .9s cubic-bezier(.2, .9, .3, 1); }

/* Sepuluh ruas, setiap ruas 10 markah */
.ruas { -webkit-mask: repeating-linear-gradient(90deg, #000 0 calc(10% - 3px), transparent 0 10%); mask: repeating-linear-gradient(90deg, #000 0 calc(10% - 3px), transparent 0 10%); border-radius: 5px; overflow: hidden; }
.ruas-isi { background: linear-gradient(180deg, #5CC8F5, #1789D6); transform-origin: left; animation: tumbuh .7s cubic-bezier(.2, .9, .3, 1) calc(var(--i) * 70ms) backwards; }
.markah { border-radius: 14px; background: linear-gradient(180deg, #FFE9CC, #FFD6A1); color: #7A3A00; box-shadow: inset 0 2px 1px rgba(255, 255, 255, .8); }

.isi { animation: masuk .3s cubic-bezier(.2, .9, .3, 1); }
@keyframes masuk { from { opacity: 0; transform: translateY(12px); } }
@keyframes naik { from { transform: scaleY(0); } }
@keyframes tumbuh { from { transform: scaleX(0); } }
@keyframes pusing { from { stroke-dasharray: 0 100; } }
@media (prefers-reduced-motion: reduce) { .isi, .tiang, .cincin, .ruas-isi { animation: none; } }
</style>
