<script setup>
import { computed } from 'vue'

// Ikon dua warna (garis ungu, isi kuning) untuk kelas dan subjek.
const props = defineProps({ nama: { type: String, required: true } })

const PADANAN = {
    'Kelas Membaca': 'buku', 'Tahun 3 & 4': 'timbunan', 'Tahun 5 & 6': 'sasaran',
    'Tingkatan 1': 'pensel', 'Tingkatan 2 & 3': 'topi', 'Tingkatan 4 & 5': 'piala',
    'Bahasa Melayu': 'buku', 'Bahasa Inggeris': 'huruf', Matematik: 'kira', Sains: 'kelalang', Sejarah: 'skrol',
}
const ikon = computed(() => PADANAN[props.nama] ?? 'buku')
</script>

<template>
    <svg viewBox="0 0 32 32" fill="#FFD328" stroke="#43209C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <template v-if="ikon === 'buku'"><path fill="#fff" d="M16 9c-3-2.5-7-3-12-3v18c5 0 9 .5 12 3 3-2.5 7-3 12-3V6c-5 0-9 .5-12 3Z" /><path d="M16 9c3-2.5 7-3 12-3v18c-5 0-9 .5-12 3Z" /><path fill="none" d="M8 11.5c1.500 0 3 .3 4.500.9M8 16c1.500 0 3 .3 4.500.9" /></template>
        <template v-else-if="ikon === 'timbunan'"><rect x="5" y="20" width="22" height="7" rx="2" /><rect x="7" y="13" width="20" height="7" rx="2" fill="#fff" /><rect x="5" y="6" width="20" height="7" rx="2" /><path fill="none" d="M10 6v7M12 13v7M10 20v7" /></template>
        <template v-else-if="ikon === 'sasaran'"><circle cx="15" cy="17" r="11" fill="#fff" /><circle cx="15" cy="17" r="6.500" /><circle cx="15" cy="17" r="1.800" fill="#43209C" /><path fill="none" d="m15 17 9-9" /><path d="M23 9V5l4-2v3h3l-2 4h-4Z" /></template>
        <template v-else-if="ikon === 'pensel'"><path d="m6 21 15-15 5 5-15 15-6.500 1.500Z" /><path fill="none" d="m17.500 9.500 5 5M6 21l5 5" /></template>
        <template v-else-if="ikon === 'topi'"><path fill="#fff" d="M8 14v8c2 2.500 5 3.500 8 3.500s6-1 8-3.500v-8" /><path d="M16 6 2.500 12.500 16 19l13.500-6.500Z" /><path fill="none" d="M27 14v8" /><circle cx="27" cy="23.500" r="1.500" /></template>
        <template v-else-if="ikon === 'piala'"><path fill="none" d="M9 8H4c0 5 2 8 6 8M23 8h5c0 5-2 8-6 8" /><path d="M9 5h14v8c0 5-3 8-7 8s-7-3-7-8Z" /><path fill="#fff" d="M11 28c0-2.500 2-3.500 5-3.500s5 1 5 3.500Z" /><path fill="none" d="M16 21v3.500" /></template>
        <template v-else-if="ikon === 'huruf'"><path d="M5 6h22a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H15l-6 5v-5H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z" /><path fill="none" d="m8.500 18.500 3.500-8.500 3.500 8.500M9.700 15.800h4.600" /><circle cx="21" cy="16" r="2.600" fill="#fff" /><path fill="none" d="M23.600 13.300v5.300" /></template>
        <template v-else-if="ikon === 'kira'"><rect x="6" y="3" width="20" height="26" rx="3" /><rect x="10" y="7" width="12" height="5" rx="1" fill="#fff" /><path fill="none" stroke-width="2.600" d="M11 17h.01M16 17h.01M21 17h.01M11 21h.01M16 21h.01M21 21h.01M11 25h.01M16 25h5" /></template>
        <template v-else-if="ikon === 'kelalang'"><path fill="#fff" d="M12.500 4v8L5.500 24.500A2.500 2.500 0 0 0 7.700 28h16.600a2.500 2.500 0 0 0 2.200-3.500L19.500 12V4" /><path d="m9 19-3.500 5.500A2.500 2.500 0 0 0 7.700 28h16.600a2.500 2.500 0 0 0 2.200-3.500L23 19c-4 2-6-1.500-14 0Z" /><path fill="none" d="M10.500 4h11" /></template>
        <template v-else-if="ikon === 'skrol'"><path fill="#fff" d="M9 4h15a3 3 0 0 1 3 3v3h-5v14H9Z" /><path d="M5 22h14v2.500a3.500 3.500 0 0 0 3.500 3.500H8.500A3.500 3.500 0 0 1 5 24.500ZM22 10V7a2.500 2.500 0 0 1 5 0v3Z" /><path fill="none" d="M12.500 9.500H18M12.500 14H18" /></template>
    </svg>
</template>
