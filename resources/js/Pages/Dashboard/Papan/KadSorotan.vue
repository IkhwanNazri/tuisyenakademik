<script setup>
// Jadual transaksi terkini
import { Link } from '@inertiajs/vue3'
import { faReceipt } from '@fortawesome/free-solid-svg-icons'
import IkonHias from '../../../Components/IkonHias.vue'
import { rm } from '../../../composables/format.js'
import { KAD_PUTIH, NADA, temaAvatar } from './utiliti'

defineProps({
    senarai: { type: Array, required: true }, // [{ id, inisial, tajuk, sub, jumlah, status: { label, nada }, href }]
})
</script>

<template>
    <section :class="[KAD_PUTIH, 'min-w-0']">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <IkonHias :ikon="faReceipt" tema="biru" :saiz="38" />
                <h2 class="text-[16px] font-semibold">Transaksi terkini</h2>
            </div>
            <Link href="/panel/transaksi"
                class="text-[13px] font-medium text-[#4B2E91] dark:text-[#C4B5FD] hover:underline">
                Lihat semua
            </Link>
        </div>
        <div class="mt-3">
            <table class="w-full table-fixed text-left text-[13px]">
                <thead>
                    <tr class="text-[12px] text-[#9C97B3] dark:text-[#8F8AA8]">
                        <th scope="col" class="py-2 pr-3 font-medium">Nama</th>
                        <th scope="col" class="hidden w-[110px] whitespace-nowrap px-3 py-2 text-right font-medium sm:table-cell">Jumlah</th>
                        <th scope="col" class="w-[116px] py-2 px-3 sm:w-[140px] font-medium">Status</th>
                        <th scope="col" class="hidden w-[84px] py-2 pl-3 sm:table-cell"><span class="sr-only">Tindakan</span></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(b, i) in senarai" :key="b.id" :style="{ '--k': i }"
                        class="baris-masuk baris-geser baris-jadual group [&>td]:py-2.5 [&>td:first-child]:rounded-l-2xl [&>td:last-child]:rounded-r-2xl hover:[&>td]:bg-[#F7F4FE] dark:hover:[&>td]:bg-white/5">
                        <td class="pr-3 pl-2">
                            <div class="flex items-center gap-3 min-w-0">
                                <IkonHias :ikon="b.inisial" :tema="temaAvatar(i)" :saiz="40" bulat />
                                <div class="min-w-0">
                                    <p class="text-[14px] font-medium truncate">{{ b.tajuk }}</p>
                                    <p class="text-[12px] text-[#9C97B3] dark:text-[#8F8AA8] truncate">{{ b.sub }}<span class="sm:hidden">, {{ rm(b.jumlah) }}</span></p>
                                </div>
                            </div>
                        </td>
                        <td class="hidden whitespace-nowrap px-3 text-right font-medium tabular-nums sm:table-cell">{{ rm(b.jumlah) }}</td>
                        <td class="px-3">
                            <span
                                :class="['inline-flex items-center h-7 px-3 rounded-full text-[12px] font-medium whitespace-nowrap', NADA[b.status.nada]]">{{
                                b.status.label }}</span>
                        </td>
                        <td class="hidden pl-3 pr-2 text-right sm:table-cell">
                            <Link :href="b.href"
                                class="inline-flex items-center h-8 px-4 rounded-full ring-1 ring-[#E1DBF2] dark:ring-white/[.06] text-[12px] font-medium bg-white dark:bg-[#1A1826] hover:ring-[#4B2E91] hover:text-[#4B2E91]">
                                Buka</Link>
                        </td>
                    </tr>
                    <tr v-if="!senarai.length">
                        <td colspan="4" class="py-10 text-center text-[13px] text-[#B4AFC8] dark:text-[#8F8AA8]">
                            Tiada transaksi lagi.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</template>
