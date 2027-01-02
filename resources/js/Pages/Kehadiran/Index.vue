<script setup>
import { computed } from 'vue'
import HalamanCrud from '../../Components/HalamanCrud.vue'
import { jadiPilihan } from '../../composables/format.js'
import { dariKunci } from '../../composables/kelas.js'

// Data datang dari Admin\KehadiranController@index
const props = defineProps({
    senarai: Object,
    tapis: Object,
    jumlah: Object,
    senaraiPelajar: Array,
})

const ringkasan = computed(() => [
    { label: 'Hadir hari ini', nilai: props.jumlah.hariIni },
    { label: 'Jumlah rekod', nilai: props.jumlah.semua },
])

const tab = computed(() => [
    { kunci: 'semua', label: 'Semua', bil: props.jumlah.semua },
    { kunci: 'hari-ini', label: 'Hari ini', bil: props.jumlah.hariIni },
])

const lajur = [
    { kunci: 'nama', label: 'Pelajar' },
    { kunci: 'kelas', label: 'Kelas' },
    { kunci: 'tarikh', label: 'Tarikh' },
    { kunci: 'masa', label: 'Masa' },
]

// Kad di telefon
const kad = (b) => ({
    tajuk: b.nama,
    sub: [b.kelas, dariKunci(b.tarikh).toLocaleDateString('ms-MY', { weekday: 'short', day: 'numeric', month: 'short' })].filter(Boolean).join(', '),
    kanan: b.masa,
})

const medan = computed(() => [
    { kunci: 'pelajar_id', label: 'Pelajar', wajib: true, pilihan: jadiPilihan(props.senaraiPelajar) },
    { kunci: 'tarikh', label: 'Tarikh', jenis: 'date', wajib: true, separuh: true },
    { kunci: 'masa', label: 'Masa', jenis: 'time', wajib: true, separuh: true },
])
</script>

<template>
    <HalamanCrud
        tajuk="Kehadiran" url="/panel/kehadiran" petunjuk-cari="Cari nama pelajar atau kelas..."
        :senarai="senarai" :tapis="tapis" :ringkasan="ringkasan" :tab="tab" :lajur="lajur" :medan="medan" :kad="kad"
    >
        <template #sel-nama="{ baris }">
            <span class="font-semibold text-purple-800 dark:text-purple-300">{{ baris.nama ?? '-' }}</span>
        </template>
    </HalamanCrud>
</template>
