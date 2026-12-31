<script setup>
// Kelas yang diajar: hari, masa dan bilangan pelajar
import { warnaPelajar } from '../../ikon/warna.js'
import IkonWarna from '../../Components/IkonWarna.vue'

defineProps({ kelas: { type: Array, required: true } }) // [{ nama, hari, masa, bil_pelajar }]
</script>

<template>
    <ul v-if="kelas.length" class="space-y-4">
        <li v-for="k in kelas" :key="k.nama" class="flex items-center gap-3">
            <IkonWarna :ikon="warnaPelajar" class="shrink-0 text-[38px]" />
            <div class="min-w-0 flex-1">
                <p class="break-words font-semibold">{{ k.nama }}</p>
                <p class="text-sm text-[#5F5A75] dark:text-[#B4AFCA]">{{ k.hari ? `${k.hari}, ${k.masa}` : 'Jadual belum ditetapkan' }}</p>
            </div>
            <p class="shrink-0 text-sm font-medium tabular-nums">{{ k.bil_pelajar }} pelajar</p>
        </li>
    </ul>
    <p v-else class="text-sm">Belum ada kelas. Admin akan pilih kelas anda.</p>
</template>
