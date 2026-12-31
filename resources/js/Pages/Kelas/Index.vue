<script setup>
import { computed, nextTick, ref } from 'vue'
import HalamanCrud from '../../Components/HalamanCrud.vue'
import Helaian from '../../Components/Helaian.vue'
import { rm } from '../../composables/format.js'

// Data datang dari Admin\KelasController@index
const props = defineProps({
    senarai: Object,
    tapis: Object,
    jumlah: Object,
})

const ringkasan = computed(() => [
    { label: 'Jumlah kelas', nilai: props.jumlah.semua },
    { label: 'Pelajar dalam kelas', nilai: props.jumlah.pelajar },
    { label: 'Pelajar tiada kelas', nilai: props.jumlah.tiadaKelas },
    { label: 'Belum ada guru', nilai: props.jumlah.tiadaGuru },
])

const lajur = [
    { kunci: 'nama', label: 'Kelas' },
    { kunci: 'guru', label: 'Guru' },
    { kunci: 'pelajar', label: 'Pelajar' },
    { kunci: 'harga_pendaftaran', label: 'Pendaftaran' },
    { kunci: 'yuran_bulanan', label: 'Bulanan' },
]

// Senarai pelajar bagi kelas yang ditekan
const helaian = ref(null)
const dipilih = ref(null)
const bukaPelajar = async (kelas) => {
    dipilih.value = kelas
    await nextTick()
    helaian.value.buka()
}

// Guru dipilih di /panel/guru
const medan = [
    { kunci: 'nama', label: 'Nama kelas', wajib: true },
    { kunci: 'tingkatan', label: 'Tingkatan' },
    { kunci: 'harga_pendaftaran', label: 'Pendaftaran (RM)', jenis: 'number', wajib: true, separuh: true },
    { kunci: 'yuran_bulanan', label: 'Bulanan (RM)', jenis: 'number', wajib: true, separuh: true },
]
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
        <template #sel-pelajar="{ baris }">
            <button v-if="baris.pelajar.length" type="button" class="-mx-2 rounded-xl px-2 py-1.5 text-left hover:bg-purple-50 dark:hover:bg-white/5" @click="bukaPelajar(baris)">
                <span class="block whitespace-nowrap font-semibold text-purple-800 underline underline-offset-4 dark:text-purple-300">{{ baris.pelajar.length }} pelajar</span>
                <span class="block max-w-[220px] truncate text-xs text-gray-500">{{ baris.pelajar.map((p) => p.nama).join(', ') }}</span>
            </button>
            <span v-else class="text-gray-500">Belum ada</span>
        </template>
        <template #sel-harga_pendaftaran="{ baris }">{{ rm(baris.harga_pendaftaran) }}</template>
        <template #sel-yuran_bulanan="{ baris }">{{ rm(baris.yuran_bulanan) }}</template>
    </HalamanCrud>

    <Helaian ref="helaian" :tajuk="dipilih?.nama ?? ''" :sub="`${dipilih?.pelajar.length ?? 0} pelajar`">
        <ol class="max-h-[55vh] divide-y divide-[#EEEAF6] overflow-y-auto dark:divide-white/10">
            <li v-for="(p, i) in dipilih?.pelajar" :key="p.id" class="flex gap-3 py-2.5">
                <span class="w-6 shrink-0 tabular-nums text-[#6B6680] dark:text-[#A9A4C0]">{{ i + 1 }}</span>
                <span class="min-w-0">
                    <span class="block break-words font-medium">{{ p.nama }}</span>
                    <span v-if="p.penjaga" class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">{{ p.penjaga }}, {{ p.telefon }}</span>
                </span>
            </li>
        </ol>
    </Helaian>
</template>
