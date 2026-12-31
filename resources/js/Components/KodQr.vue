<script setup>
// Kod QR kehadiran seorang pelajar. Isi kod = ID pelajar, sama seperti yang dibaca di /panel/imbas-qr.
import { computed } from 'vue'
import { renderSVG } from 'uqr'

const props = defineProps({
    pelajarId: { type: Number, required: true },
    nama: { type: String, required: true },
})

const svg = computed(() => renderSVG(String(props.pelajarId), { ecc: 'H', border: 2 }))
</script>

<template>
    <!-- Latar putih kekal dalam mod gelap supaya kamera boleh baca -->
    <div role="img" :aria-label="`Kod QR ${nama}`" class="overflow-hidden rounded-3xl bg-white p-2 [&>svg]:block [&>svg]:h-auto [&>svg]:w-full" v-html="svg"></div>
</template>
