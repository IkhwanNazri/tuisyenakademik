<script setup>
import { computed } from 'vue'
import HalamanCrud from '../../Components/HalamanCrud.vue'
import LencanaStatus from '../../Components/LencanaStatus.vue'
import PautanWasap from '../../Components/PautanWasap.vue'
import { jadiPilihan, rm } from '../../composables/format.js'

// Data datang dari Admin\TransaksiController@index
const props = defineProps({
    senarai: Object,
    tapis: Object,
    jumlah: Object,
    senaraiDaftar: Array,
})

const BULAN = [
    'Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun',
    'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember',
]
const JENIS = { registration: 'Pendaftaran', monthly: 'Yuran bulanan', module: 'Buku & Modul', other: 'Lain-lain' }

const ringkasan = computed(() => [
    { label: 'Jumlah transaksi', nilai: props.jumlah.semua },
    { label: 'Jumlah kutipan', nilai: props.jumlah.kutipan, awalan: 'RM ' },
])

const tab = computed(() => [
    { kunci: 'semua', label: 'Semua', bil: props.jumlah.semua },
    { kunci: 'success', label: 'Sudah bayar', bil: props.jumlah.success },
    { kunci: 'pending', label: 'Belum bayar', bil: props.jumlah.pending },
    { kunci: 'failed', label: 'Gagal', bil: props.jumlah.failed },
])

const lajur = [
    { kunci: 'pelajar', label: 'Pelajar' },
    { kunci: 'type', label: 'Jenis' },
    { kunci: 'jumlah', label: 'Jumlah' },
    { kunci: 'tarikh', label: 'Tarikh' },
    { kunci: 'dihantar', label: 'Masa hantar' },
    { kunci: 'status', label: 'Status' },
]

// Kad di telefon
const kad = (b) => ({
    tajuk: b.pelajar,
    sub: [JENIS[b.type] ?? b.type, b.bulan].filter(Boolean).join(', '),
    kanan: rm(b.jumlah),
    butir: [['Kod bil', b.bill_code]],
})

const medan = computed(() => [
    { kunci: 'daftar_id', label: 'Pelajar (pendaftaran)', wajib: true, pilihan: jadiPilihan(props.senaraiDaftar, 'student_name') },
    {
        kunci: 'type', label: 'Jenis', wajib: true, separuh: true, asal: 'monthly',
        pilihan: Object.entries(JENIS).map(([nilai, label]) => ({ nilai, label })),
    },
    { kunci: 'bulan', label: 'Bulan', separuh: true, pilihan: BULAN.map((b) => ({ nilai: b, label: b })) },
    { kunci: 'tahun', label: 'Tahun', jenis: 'number', separuh: true, asal: new Date().getFullYear() },
    { kunci: 'jumlah', label: 'Jumlah (RM)', jenis: 'number', wajib: true, separuh: true },
    { kunci: 'tarikh', label: 'Tarikh', jenis: 'date', separuh: true },
    {
        kunci: 'status', label: 'Status', wajib: true, asal: 'success',
        pilihan: [
            { nilai: 'success', label: 'Sudah bayar' },
            { nilai: 'pending', label: 'Belum bayar' },
            { nilai: 'failed', label: 'Gagal' },
        ],
    },
])
</script>

<template>
    <HalamanCrud
        tajuk="Transaksi" url="/panel/transaksi" petunjuk-cari="Cari nama pelajar atau kod bil..."
        :senarai="senarai" :tapis="tapis" :ringkasan="ringkasan" :tab="tab" :lajur="lajur" :medan="medan" :kad="kad"
    >
        <template #sel-pelajar="{ baris }">
            <p class="font-semibold text-purple-800 dark:text-purple-300">{{ baris.pelajar ?? '-' }}</p>
            <p class="text-xs text-gray-500">{{ baris.bill_code }}</p>
        </template>
        <template #sel-type="{ baris }">
            <p>{{ JENIS[baris.type] ?? baris.type }}</p>
            <p class="text-xs text-gray-500">{{ baris.bulan }} {{ baris.tahun }}</p>
        </template>
        <template #sel-jumlah="{ baris }">{{ rm(baris.jumlah) }}</template>
        <template #sel-status="{ baris }"><LencanaStatus :status="baris.status" /></template>
        <template #lencana="{ baris }"><LencanaStatus :status="baris.status" /></template>
        <template #tindakan="{ baris }">
            <a :href="`/transaction/${baris.id}/pdf`" target="_blank" rel="noopener" class="inline-block rounded-lg px-2.5 py-2 text-purple-700 hover:bg-purple-50 dark:text-purple-300 dark:hover:bg-white/5">Lihat resit</a>
            <PautanWasap :href="baris.wasap" label="Hantar resit" />
        </template>
    </HalamanCrud>
</template>
