<script setup>
// 12 petak bulan: dibayar / separuh / belum
defineProps({ status: { type: Object, required: true } }) // { Januari: 'dibayar', ... }

const RUPA = {
    dibayar: { label: 'Dibayar', kelas: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300' },
    separa: { label: 'Separuh', kelas: 'bg-amber-100 text-amber-900 dark:bg-amber-500/15 dark:text-amber-300' },
    belum: { label: 'Belum', kelas: 'bg-[#F3EFFA] text-[#5F5A75] dark:bg-white/5 dark:text-[#A9A4C0]' },
    tiada: { label: '-', kelas: 'bg-[#F8F6FC] text-[#77718F] dark:bg-white/[.03] dark:text-[#8F8AA8]' },
}
</script>

<template>
    <div class="grid grid-cols-4 gap-2 sm:grid-cols-6">
        <div v-for="(s, bulan) in status" :key="bulan" class="rounded-2xl py-2.5 text-center" :class="RUPA[s].kelas">
            <p class="text-sm font-semibold"><span aria-hidden="true">{{ bulan.slice(0, 3) }}</span><span class="sr-only">{{ bulan }}</span></p>
            <p class="text-xs">{{ RUPA[s].label }}</p>
        </div>
    </div>
</template>
