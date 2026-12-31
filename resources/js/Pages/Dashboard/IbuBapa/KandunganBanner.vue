<script setup>
// Isi satu banner: gambar penuh (atau lukisan buku) dan tulisan. Induk mesti `relative isolate`.
import LukisanBuku from './LukisanBuku.vue'

defineProps({ banner: { type: Object, required: true } }) // { label, tajuk, teks, gambar }
</script>

<template>
    <img v-if="banner.gambar" :src="banner.gambar" alt="" class="absolute inset-0 -z-20 size-full object-cover" draggable="false">
    <LukisanBuku v-else class="absolute -bottom-1 right-2 -z-10 h-auto w-[38%] max-w-[150px]" />
    <!-- Tabir supaya tulisan jelas di atas apa-apa gambar -->
    <span v-if="banner.gambar && banner.tajuk" class="tabir absolute inset-0 -z-10"></span>

    <div v-if="banner.tajuk" class="w-[58%]">
        <p v-if="banner.label" class="mb-[7px] w-fit rounded-full bg-white px-[11px] py-[3px] text-xs font-semibold text-[#4C1D95]">{{ banner.label }}</p>
        <h2 class="break-words text-xl font-bold leading-[1.15] tracking-tight">{{ banner.tajuk }}</h2>
        <!-- Ruang cukup untuk label atau teks, bukan dua-dua -->
        <p v-if="banner.teks && !banner.label" class="mt-1 text-pretty text-sm leading-snug text-white/90">{{ banner.teks }}</p>
    </div>
</template>

<style scoped>
.tabir { background: linear-gradient(90deg, rgba(91, 33, 182, .96) 30%, rgba(91, 33, 182, .5) 62%, rgba(91, 33, 182, 0)); }
</style>
