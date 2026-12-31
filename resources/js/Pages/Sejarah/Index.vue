<script setup>
// Sejarah bayaran (ibu bapa): satu resit bagi setiap bulan. Data: TransactionController@listTransactions
import { computed, ref } from 'vue'
import HalamanIbuBapa from '../../Components/HalamanIbuBapa.vue'
import IkonWarna from '../../Components/IkonWarna.vue'
import ResitBulan from './ResitBulan.vue'
import { warnaSejarah } from '../../ikon/warna.js'
import { rm } from '../../composables/format.js'
import { dariKunci, namaPendek } from '../../composables/kelas.js'

const props = defineProps({
    bayaran: { type: Array, required: true }, // [{ id, daftar_id, pelajar, jumlah, keterangan, tarikh, status, bill_code }]
})

const tahunIni = new Date().getFullYear()
const jumlahTahunIni = computed(() => props.bayaran
    .filter((b) => b.status === 'success' && b.tarikh.startsWith(`${tahunIni}`))
    .reduce((jumlah, b) => jumlah + b.jumlah, 0))

// Tapis ikut anak. null = semua
const anak = computed(() => [...new Map(props.bayaran.filter((b) => b.pelajar).map((b) => [b.daftar_id, namaPendek(b.pelajar)]))])
const tapis = ref(null)
const pilihan = computed(() => [[null, 'Semua'], ...anak.value])

const ikutBulan = computed(() => {
    const kumpulan = new Map()
    props.bayaran
        .filter((b) => tapis.value === null || b.daftar_id === tapis.value)
        .forEach((b) => {
            const bulan = b.tarikh.slice(0, 7)
            kumpulan.set(bulan, [...(kumpulan.get(bulan) ?? []), b])
        })
    return [...kumpulan].sort(([a], [b]) => b.localeCompare(a))
})
const namaBulan = (bulan) => dariKunci(`${bulan}-01`).toLocaleDateString('ms-MY', { month: 'long', year: 'numeric' })
</script>

<template>
    <HalamanIbuBapa tajuk="Sejarah" sub="Semua bayaran anda">
        <p class="px-1 text-white md:text-inherit">
            <span class="block text-[15px]">Sudah bayar tahun {{ tahunIni }}</span>
            <span class="text-[38px] font-bold leading-tight tracking-tight tabular-nums">{{ rm(jumlahTahunIni) }}</span>
        </p>

        <div v-if="anak.length > 1" role="group" aria-label="Tapis ikut anak" class="tanpa-skrol -mx-4 mt-3 flex gap-2 overflow-x-auto px-4 py-1 md:mx-0 md:px-0">
            <button
                v-for="[id, nama] in pilihan" :key="nama + id" type="button" :aria-pressed="tapis === id"
                class="h-11 shrink-0 rounded-full px-5 text-sm font-semibold active:scale-[.96]"
                :class="tapis === id ? 'bg-[#FFD02E] text-[#3A2600]' : 'bg-white/90 text-[#3A3556] dark:bg-white/15 dark:text-white'"
                @click="tapis = id"
            >{{ nama }}</button>
        </div>

        <div class="mt-4 grid items-start gap-5 md:grid-cols-2">
            <ResitBulan v-for="[bulan, senarai] in ikutBulan" :key="bulan" :tajuk="namaBulan(bulan)" :senarai="senarai" />
        </div>
        <div v-if="!bayaran.length" class="kad-kilat flex items-center gap-4 p-5">
            <IkonWarna :ikon="warnaSejarah" class="shrink-0 text-[46px]" />
            <p><span class="block font-semibold">Belum ada bayaran</span><span class="text-sm">Resit keluar di sini selepas anda bayar.</span></p>
        </div>
    </HalamanIbuBapa>
</template>
