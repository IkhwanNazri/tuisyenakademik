<script setup>
// Admin lantik guru. Data: Admin\GuruController@index
import { computed } from 'vue'
import HalamanCrud from '../../Components/HalamanCrud.vue'

const props = defineProps({
    senarai: { type: Object, required: true },
    tapis: { type: Object, required: true },
    jumlah: { type: Object, required: true },
    senaraiKelas: { type: Array, required: true }, // nama kelas
})

const ringkasan = computed(() => [
    { label: 'Jumlah guru', nilai: props.jumlah.semua },
    { label: 'Belum ada kelas', nilai: props.jumlah.tiadaKelas },
])

const lajur = [
    { kunci: 'nama', label: 'Guru' },
    { kunci: 'kelas', label: 'Kelas' },
    { kunci: 'no_tel', label: 'Telefon' },
]

const medan = computed(() => [
    { kunci: 'nama', label: 'Nama guru', wajib: true },
    { kunci: 'emel', label: 'Emel untuk login', jenis: 'email', wajib: true },
    { kunci: 'password', label: 'Password (semasa edit, kosong = tidak tukar)', jenis: 'password' },
    { kunci: 'no_tel', label: 'No. telefon', jenis: 'tel', separuh: true },
    { kunci: 'subjek', label: 'Subjek', separuh: true },
    { kunci: 'kelas', label: 'Kelas yang diajar', jenis: 'banyak', asal: [], pilihan: props.senaraiKelas.map((nama) => ({ nilai: nama, label: nama })) },
])
</script>

<template>
    <HalamanCrud tajuk="Guru" url="/panel/guru" petunjuk-cari="Cari nama atau subjek..." :senarai="senarai" :tapis="tapis" :ringkasan="ringkasan" :lajur="lajur" :medan="medan">
        <template #sel-nama="{ baris }">
            <p class="font-semibold text-purple-800 dark:text-purple-300">{{ baris.nama }}</p>
            <p class="text-xs text-gray-500 dark:text-[#A9A4C0]">{{ baris.emel }}</p>
            <p v-if="baris.subjek" class="text-xs text-gray-500 dark:text-[#A9A4C0]">{{ baris.subjek }}</p>
        </template>
        <template #sel-kelas="{ baris }">{{ baris.kelas.length ? baris.kelas.join(', ') : 'Belum dipilih' }}</template>
    </HalamanCrud>
</template>
