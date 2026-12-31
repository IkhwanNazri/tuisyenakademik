<script setup>
import { computed } from 'vue'
import HalamanCrud from '../../Components/HalamanCrud.vue'
import { jadiPilihan } from '../../composables/format.js'

// Data datang dari Admin\MarkahController@index
const props = defineProps({ senarai: Object, tapis: Object, jumlah: Object, senaraiPelajar: Array, senaraiSubjek: Array })

const ringkasan = computed(() => [
    { label: 'Jumlah rekod', nilai: props.jumlah.semua },
    { label: 'Purata semua', nilai: props.jumlah.purata },
])
const lajur = [
    { kunci: 'nama', label: 'Pelajar' },
    { kunci: 'subjek', label: 'Subjek' },
    { kunci: 'markah', label: 'Markah' },
    { kunci: 'tarikh', label: 'Tarikh' },
]
const medan = computed(() => [
    { kunci: 'pelajar_id', label: 'Pelajar', wajib: true, pilihan: jadiPilihan(props.senaraiPelajar) },
    { kunci: 'subjek', label: 'Subjek', wajib: true, separuh: true, pilihan: props.senaraiSubjek.map((s) => ({ nilai: s, label: s })) },
    { kunci: 'markah', label: 'Markah (0-100)', jenis: 'number', wajib: true, separuh: true },
    { kunci: 'ujian', label: 'Nama ujian (contoh: Ujian Januari)', wajib: true },
    { kunci: 'tarikh', label: 'Tarikh ujian', jenis: 'date', wajib: true },
])
</script>

<template>
    <HalamanCrud tajuk="Markah" url="/panel/markah" petunjuk-cari="Cari pelajar, subjek atau ujian..." :senarai="senarai" :tapis="tapis" :ringkasan="ringkasan" :lajur="lajur" :medan="medan">
        <template #sel-nama="{ baris }"><p class="font-semibold text-purple-800 dark:text-purple-300">{{ baris.nama }}</p><p class="text-xs text-gray-500">{{ baris.kelas }}</p></template>
        <template #sel-subjek="{ baris }"><p>{{ baris.subjek }}</p><p class="text-xs text-gray-500">{{ baris.ujian }}</p></template>
        <template #sel-markah="{ baris }"><span class="font-semibold tabular-nums">{{ baris.markah }}%</span></template>
    </HalamanCrud>
</template>
