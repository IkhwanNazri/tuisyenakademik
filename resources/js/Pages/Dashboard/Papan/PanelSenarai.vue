<script setup>
// Panel sisi: pelajar yang belum habis bayar yuran bulan ini
import { Link } from '@inertiajs/vue3'
import IkonHias from '../../../Components/IkonHias.vue'
import { temaAvatar } from './utiliti'

defineProps({
    senarai: { type: Array, required: true }, // [{ nama, sub, inisial }]
})
</script>

<template>
    <section>
        <h2 class="text-center text-[18px] font-semibold leading-snug">Belum bayar yuran</h2>
        <ul class="mt-4 space-y-2">
            <li v-for="(o, i) in senarai" :key="i" :style="{ '--k': i }"
                class="baris-masuk flex items-center gap-3 rounded-2xl bg-white/70 px-3 py-2.5 ring-1 ring-white/80 dark:bg-[#1A1826] dark:ring-white/[.06]">
                <IkonHias :ikon="o.inisial" :tema="temaAvatar(i)" :saiz="36" />
                <div class="min-w-0">
                    <p class="truncate text-[13px] font-semibold">{{ o.nama }}</p>
                    <p class="truncate text-[12px] text-[#6B6680] dark:text-[#A9A4C0]">{{ o.sub }}</p>
                </div>
            </li>
            <li v-if="!senarai.length" class="rounded-2xl bg-white/70 px-4 py-6 text-center text-[13px] text-[#6B6680] dark:bg-[#1A1826] dark:text-[#A9A4C0]">
                Semua yuran bulan ini selesai.
            </li>
        </ul>
        <Link v-if="senarai.length" href="/panel/pelajar" class="mt-3 block py-1 text-center text-[13px] font-semibold text-[#6E4FC4] hover:underline dark:text-[#C4B5FD]">Lihat semua</Link>
    </section>
</template>
