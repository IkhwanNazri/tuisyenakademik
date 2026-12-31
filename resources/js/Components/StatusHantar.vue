<script setup>
// Status email dan WhatsApp seorang ibu bapa. Sebab gagal ditulis penuh supaya admin tahu apa perlu dibetulkan.
defineProps({ hantaran: { type: Array, required: true } }) // [{ saluran, status, ralat }]

const NAMA = { emel: 'Email', wasap: 'WhatsApp', push: 'Notification' }
const AYAT = { menunggu: 'sedang dihantar', dihantar: 'dihantar', gagal: 'gagal' }
const WARNA = {
    menunggu: 'text-[#6B6680] dark:text-[#A9A4C0]',
    dihantar: 'text-green-700 dark:text-green-400',
    gagal: 'text-red-600 dark:text-red-400',
}
</script>

<template>
    <span v-for="h in hantaran" :key="h.saluran" class="block break-words text-sm" :class="WARNA[h.status]">
        {{ NAMA[h.saluran] }} {{ AYAT[h.status] }}<template v-if="h.ralat">: {{ h.ralat }}</template>
    </span>
</template>
