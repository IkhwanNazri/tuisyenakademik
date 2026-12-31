<script setup>
// Jadual ujian (admin). Ibu bapa nampak sebagai "Ujian akan datang". Data: Admin\UjianController@index
import { computed } from 'vue'
import HalamanCrud from '../../Components/HalamanCrud.vue'

const props = defineProps({ senarai: Object, tapis: Object, jumlah: Object, senaraiKelas: Array, senaraiSubjek: Array })

const ringkasan = computed(() => [
    { label: 'Jumlah ujian', nilai: props.jumlah.semua },
    { label: 'Akan datang', nilai: props.jumlah.akanDatang },
])
const lajur = [
    { kunci: 'nama', label: 'Ujian' },
    { kunci: 'kelas', label: 'Kelas' },
    { kunci: 'tarikh', label: 'Tarikh' },
]
const pilihan = (senarai) => senarai.map((s) => ({ nilai: s, label: s }))
const medan = computed(() => [
    { kunci: 'kelas', label: 'Kelas', wajib: true, pilihan: pilihan(props.senaraiKelas) },
    { kunci: 'nama', label: 'Nama ujian (contoh: Ujian Januari)', wajib: true },
    { kunci: 'subjek', label: 'Subjek', wajib: true, separuh: true, pilihan: pilihan(props.senaraiSubjek) },
    { kunci: 'tarikh', label: 'Tarikh', jenis: 'date', wajib: true, separuh: true },
    { kunci: 'mula', label: 'Masa mula', jenis: 'time', separuh: true },
    { kunci: 'tamat', label: 'Masa tamat', jenis: 'time', separuh: true },
    { kunci: 'nota', label: 'Nota (contoh: Bab 1 hingga 4)' },
])
</script>

<template>
    <HalamanCrud tajuk="Ujian" url="/panel/ujian" petunjuk-cari="Cari ujian, subjek atau kelas..." :senarai="senarai" :tapis="tapis" :ringkasan="ringkasan" :lajur="lajur" :medan="medan">
        <template #sel-nama="{ baris }"><p class="font-semibold text-purple-800 dark:text-purple-300">{{ baris.subjek }}</p><p class="text-xs text-gray-500">{{ baris.nama }}</p></template>
        <template #sel-tarikh="{ baris }"><p>{{ baris.tarikh }}</p><p class="text-xs text-gray-500">{{ baris.masa }}</p></template>
    </HalamanCrud>
</template>
