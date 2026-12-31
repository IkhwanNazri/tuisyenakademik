<script setup>
import { computed } from 'vue'

// Lencana warna untuk status bayaran
const props = defineProps({ status: { type: String, default: 'pending' } })

const BERJAYA = { label: 'Sudah bayar', warna: 'bg-green-100 text-green-700' }
const SENARAI = {
    paid: BERJAYA,
    success: BERJAYA,
    failed: { label: 'Gagal', warna: 'bg-red-100 text-red-700' },
}

const papar = computed(() => SENARAI[props.status] ?? { label: 'Belum bayar', warna: 'bg-amber-100 text-amber-800' })
</script>

<template>
    <span class="whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold" :class="papar.warna">{{ papar.label }}</span>
</template>
