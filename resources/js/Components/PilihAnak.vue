<script setup>
// Pilihan anak. Tidak dipaparkan jika hanya seorang.
defineProps({
    anak: { type: Array, required: true }, // [{ daftar_id, nama }]
    atasUngu: { type: Boolean, default: false }, // latar ungu: pilihan jadi kuning supaya jelas
})
const dipilih = defineModel({ type: Number })
</script>

<template>
    <div v-if="anak.length > 1" class="tanpa-skrol flex gap-2 overflow-x-auto p-0.5" role="group" aria-label="Pilih anak">
        <button
            v-for="a in anak" :key="a.daftar_id" type="button" :aria-pressed="dipilih === a.daftar_id"
            class="h-11 max-w-[60vw] shrink-0 truncate rounded-full px-5 text-sm font-semibold transition active:scale-[.97] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-500"
            :class="dipilih === a.daftar_id
                ? (atasUngu ? 'bg-[#FFD84D] text-[#241A3D]' : 'bg-purple-900 text-white dark:bg-violet-600')
                : (atasUngu ? 'bg-white/15 text-white' : 'bg-white/85 text-[#3A3556] dark:bg-white/10 dark:text-[#EEEBFA]')"
            @click="dipilih = a.daftar_id"
        >
            {{ a.nama }}
        </button>
    </div>
</template>
