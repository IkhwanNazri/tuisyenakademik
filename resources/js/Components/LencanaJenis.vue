<script setup>
// Badge pelajar lama atau baru. Tiada jenis (harga diubah admin) = tiada badge.
defineProps({ jenis: { type: String, default: null } })
</script>

<template>
    <span v-if="jenis === 'lama'" class="inline-block rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold text-green-800">Pelajar lama</span>
    <span v-else-if="jenis === 'baru'" class="inline-block rounded-full bg-purple-100 px-2 py-0.5 text-xs font-semibold text-purple-800">Pelajar baru</span>
</template>
