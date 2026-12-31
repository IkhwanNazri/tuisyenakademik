<script setup>
// Ikon pintasan Home: isian penuh warna di belakang garisan, tanpa kilauan. Data: resources/js/ikon/warna.js
import { computed } from 'vue'
import Ikon from './Ikon.vue'

const props = defineProps({ ikon: { type: Object, required: true } }) // { garis, isian }

const isian = computed(() => {
    const laluan = [...props.ikon.garis.isi.matchAll(/ d="([^"]+)"/g)].map((m) => m[1])
    return props.ikon.isian.map(([bentuk, warna]) => ({ d: laluan[bentuk] ?? bentuk, warna }))
})
</script>

<template>
    <span class="relative inline-block size-[1em] [--ikon-putih:#fff] dark:[--ikon-putih:#4B3A7A]" aria-hidden="true">
        <svg viewBox="0 0 24 24" class="absolute inset-0 size-full"><path v-for="(b, i) in isian" :key="i" :d="b.d" :fill="b.warna" /></svg>
        <Ikon :ikon="ikon.garis" :tebal="1.5" class="absolute inset-0 text-[#2E1065] dark:text-[#F3EDFF]" />
    </span>
</template>
