<script setup>
// Butang bulat 1, 2, 3 untuk tukar anak (latar ungu). Tidak dipaparkan jika hanya seorang.
import { namaPendek } from '../composables/kelas.js'

defineProps({ anak: { type: Array, required: true } }) // [{ daftar_id, nama }]
const dipilih = defineModel({ type: Number })
</script>

<template>
    <div v-if="anak.length > 1" role="group" aria-label="Pilih anak" class="flex gap-2">
        <button
            v-for="(a, i) in anak" :key="a.daftar_id" type="button"
            :aria-pressed="a.daftar_id === dipilih" :aria-label="`Anak ${i + 1}, ${namaPendek(a.nama)}`"
            class="nombor grid size-11 place-items-center rounded-full text-lg font-bold"
            :class="a.daftar_id === dipilih ? 'butang-gel' : 'bg-white/20 text-white'"
            @click="dipilih = a.daftar_id"
        >
            {{ i + 1 }}
        </button>
    </div>
</template>

<style scoped>
.nombor { transition: transform .12s ease-out; }
.nombor:active { transform: scale(.9); }
.nombor:focus-visible { outline: 3px solid #fff; outline-offset: 2px; }
</style>
