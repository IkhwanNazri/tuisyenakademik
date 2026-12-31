<script setup>
// Satu ikon Biskit. Saiz ikut saiz tulisan (cth. class="text-xl"), warna ikut warna tulisan.
defineProps({
    ikon: { type: Object, required: true }, // dari resources/js/ikon/biskit.js
    tebal: { type: Number, default: 1.75 }, // tebal garisan
})
</script>

<template>
    <!-- isi datang dari fail kita sendiri, bukan input pengguna -->
    <svg class="ikon shrink-0" viewBox="0 0 24 24" width="1em" height="1em" fill="none" aria-hidden="true" :style="{ '--tebal': tebal }" v-html="ikon.isi" />
</template>

<style scoped>
.ikon :deep([stroke-width]) { stroke-width: var(--tebal); }
</style>
