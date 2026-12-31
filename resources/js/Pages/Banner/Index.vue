<script setup>
import { computed } from 'vue'
import HalamanCrud from '../../Components/HalamanCrud.vue'
import BannerPromosi from '../Dashboard/IbuBapa/BannerPromosi.vue'

// Data datang dari Admin\BannerController@index
const props = defineProps({ senarai: Object, tapis: Object, jumlah: Object })

const ringkasan = computed(() => [
    { label: 'Jumlah banner', nilai: props.jumlah.semua },
    { label: 'Sedang dipapar', nilai: props.jumlah.aktif },
])
const lajur = [
    { kunci: 'tajuk', label: 'Banner' },
    { kunci: 'aktif', label: 'Papar' },
    { kunci: 'susunan', label: 'Susunan' },
]
const medan = [
    { kunci: 'tajuk', label: 'Tajuk', wajib: true },
    { kunci: 'label', label: 'Label kecil (contoh: Pendaftaran dibuka)' },
    { kunci: 'teks', label: 'Teks' },
    { kunci: 'pautan', label: 'Pautan (contoh: /user/bayaran)' },
    { kunci: 'gambar', label: 'Gambar (kosong = lukisan buku)', jenis: 'gambar' },
    { kunci: 'aktif', label: 'Papar', wajib: true, separuh: true, asal: '1', pilihan: [{ nilai: '1', label: 'Ya' }, { nilai: '0', label: 'Tidak' }] },
    { kunci: 'susunan', label: 'Susunan', jenis: 'number', wajib: true, separuh: true, asal: 1 },
]
</script>

<template>
    <HalamanCrud tajuk="Banner" url="/panel/banner" petunjuk-cari="Cari tajuk banner..." :senarai="senarai" :tapis="tapis" :ringkasan="ringkasan" :lajur="lajur" :medan="medan">
        <!-- Pratonton sebenar, sama seperti di telefon ibu bapa -->
        <template #sel-tajuk="{ baris }"><div class="w-[320px]"><BannerPromosi :senarai="[{ ...baris, pautan: '' }]" /></div></template>
        <template #sel-aktif="{ baris }">{{ baris.aktif === '1' ? 'Ya' : 'Tidak' }}</template>
    </HalamanCrud>
</template>
