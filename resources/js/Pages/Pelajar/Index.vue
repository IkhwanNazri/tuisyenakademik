<script setup>
import { computed } from 'vue'
import HalamanCrud from '../../Components/HalamanCrud.vue'
import PautanWasap from '../../Components/PautanWasap.vue'
import { jadiPilihan, rm } from '../../composables/format.js'

// Data datang dari Admin\PelajarController@index
const props = defineProps({
    senarai: Object,
    tapis: Object,
    jumlah: Object,
    senaraiKelas: Array,
})

const ringkasan = computed(() => [
    { label: 'Jumlah pelajar', nilai: props.jumlah.semua },
    { label: 'Belum ada kelas', nilai: props.jumlah.tiadaKelas },
])

const lajur = [
    { kunci: 'nama', label: 'Nama' },
    { kunci: 'kelas', label: 'Kelas' },
    { kunci: 'darjah', label: 'Darjah' },
    { kunci: 'baki', label: 'Yuran bulan ini' },
]

const medan = computed(() => [
    { kunci: 'nama', label: 'Nama pelajar', wajib: true },
    { kunci: 'kelas_id', label: 'Kelas', wajib: true, pilihan: jadiPilihan(props.senaraiKelas) },
    { kunci: 'darjah', label: 'Darjah / tingkatan' },
])
</script>

<template>
    <HalamanCrud
        tajuk="Senarai Pelajar" url="/panel/pelajar" petunjuk-cari="Cari nama atau kelas..."
        :senarai="senarai" :tapis="tapis" :ringkasan="ringkasan" :lajur="lajur" :medan="medan"
    >
        <template #sel-nama="{ baris }">
            <span class="font-semibold text-purple-800 dark:text-purple-300">{{ baris.nama }}</span>
        </template>
        <template #sel-baki="{ baris }">
            <span v-if="baris.baki === null">-</span>
            <span v-else-if="baris.baki > 0" class="whitespace-nowrap font-medium text-amber-700 dark:text-amber-400">Baki {{ rm(baris.baki) }}</span>
            <span v-else class="font-medium text-green-700 dark:text-green-400">Selesai</span>
        </template>
        <template #tindakan="{ baris }">
            <PautanWasap :href="baris.wasap" label="Ingatkan" />
            <a :href="`/pelajar/${baris.id}/qr`" target="_blank" class="rounded-lg px-2.5 py-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-white/5">QR</a>
        </template>
    </HalamanCrud>
</template>
