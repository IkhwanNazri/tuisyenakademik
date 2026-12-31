<script setup>
// Satu ujian, macam kertas yang sudah ditanda: purata dibulatkan dengan pen merah.
import { dariKunci } from '../../composables/kelas.js'

defineProps({ ujian: { type: Object, required: true } }) // { nama, tarikh, purata, subjek: [{ id, subjek, markah }] }

const tulis = (tarikh) => dariKunci(tarikh).toLocaleDateString('ms-MY', { day: 'numeric', month: 'long', year: 'numeric' })
const ulasan = (purata) => {
    if (purata >= 80) return 'Cemerlang'
    if (purata >= 60) return 'Bagus'
    if (purata >= 40) return 'Boleh lagi'
    return 'Perlu bantuan'
}
</script>

<template>
    <article class="kertas pb-5 pl-11 pr-5 pt-5">
        <header class="flex items-start justify-between gap-3">
            <div class="min-w-0 pt-1">
                <h2 class="text-balance text-xl font-bold leading-tight">{{ ujian.nama }}</h2>
                <p v-if="ujian.tarikh" class="mt-1 text-sm">{{ tulis(ujian.tarikh) }}</p>
                <p class="pen mt-2 text-lg font-bold">{{ ulasan(ujian.purata) }}</p>
            </div>
            <p class="pen relative grid h-[84px] w-[92px] shrink-0 place-items-center text-[34px] font-bold tabular-nums">
                <span class="sr-only">Purata </span>{{ ujian.purata }}
                <svg viewBox="0 0 100 90" class="absolute inset-0 size-full" aria-hidden="true"><path class="bulatan" pathLength="1" d="M70 10C42 -1 8 14 6 45C4 76 40 88 66 81C92 74 101 43 86 22C78 11 62 6 46 9" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" /></svg>
            </p>
        </header>

        <ul class="mt-3">
            <li v-for="s in ujian.subjek" :key="s.id" class="baris flex items-center justify-between gap-3 text-[15px]">
                <span class="min-w-0 truncate">{{ s.subjek }}</span>
                <span class="font-bold tabular-nums">{{ s.markah }}</span>
            </li>
        </ul>
    </article>
</template>

<style scoped>
/* Garis jidar merah di kiri, garis tulisan biru di bawah setiap subjek */
.kertas { position: relative; border-radius: 6px 26px 26px 6px; background: #fff; box-shadow: 0 18px 32px -24px rgba(60, 35, 130, .7); }
.kertas::before { content: ''; position: absolute; top: 0; bottom: 0; left: 28px; width: 1.5px; background: #F3A0B0; }
.baris { height: 42px; border-bottom: 1px solid #C9DCF5; }
.pen { color: #D0213F; }
.bulatan { stroke-dasharray: 1; animation: bulat .7s ease-out .2s backwards; }
@keyframes bulat { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }
.dark .kertas { background: #211E32; box-shadow: none; }
.dark .kertas::before { background: #8C3A50; }
.dark .baris { border-color: #36456A; }
.dark .pen { color: #FF8098; }
@media (prefers-reduced-motion: reduce) { .bulatan { animation: none; } }
</style>
