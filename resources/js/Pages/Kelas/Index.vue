<script setup>
import { computed } from 'vue'
import HalamanCrud from '../../Components/HalamanCrud.vue'
import { jadiPilihan, rm } from '../../composables/format.js'

// Data datang dari Admin\KelasController@index
const props = defineProps({
    senarai: Object,
    tapis: Object,
    jumlah: Object,
    senaraiGuru: Array,
})

const ringkasan = computed(() => [
    { label: 'Jumlah kelas', nilai: props.jumlah.semua },
    { label: 'Belum ada guru', nilai: props.jumlah.tiadaGuru },
])

const lajur = [
    { kunci: 'nama', label: 'Kelas' },
    { kunci: 'guru', label: 'Guru' },
    { kunci: 'bil_pelajar', label: 'Pelajar' },
    { kunci: 'harga_pendaftaran', label: 'Pendaftaran' },
    { kunci: 'yuran_bulanan', label: 'Bulanan' },
]

const medan = computed(() => [
    { kunci: 'nama', label: 'Nama kelas', wajib: true },
    { kunci: 'tingkatan', label: 'Tingkatan' },
    { kunci: 'harga_pendaftaran', label: 'Pendaftaran (RM)', jenis: 'number', wajib: true, separuh: true },
    { kunci: 'yuran_bulanan', label: 'Bulanan (RM)', jenis: 'number', wajib: true, separuh: true },
    { kunci: 'guru_id', label: 'Guru', pilihan: jadiPilihan(props.senaraiGuru) },
])
</script>

<template>
    <HalamanCrud
        tajuk="Senarai Kelas" url="/panel/kelas" petunjuk-cari="Cari nama kelas atau tingkatan..."
        :senarai="senarai" :tapis="tapis" :ringkasan="ringkasan" :lajur="lajur" :medan="medan"
    >
        <template #sel-nama="{ baris }">
            <p class="font-semibold text-purple-800 dark:text-purple-300">{{ baris.nama }}</p>
            <p class="text-xs text-gray-500">{{ baris.tingkatan }}</p>
        </template>
        <template #sel-harga_pendaftaran="{ baris }">{{ rm(baris.harga_pendaftaran) }}</template>
        <template #sel-yuran_bulanan="{ baris }">{{ rm(baris.yuran_bulanan) }}</template>
    </HalamanCrud>
</template>
