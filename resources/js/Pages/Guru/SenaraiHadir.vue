<script setup>
// Pelajar yang sudah diimbas hari ini
import { Link } from '@inertiajs/vue3'
import { warnaHadir } from '../../ikon/warna.js'
import IkonWarna from '../../Components/IkonWarna.vue'

defineProps({ hadir: { type: Array, required: true } }) // [{ id, nama, kelas, masa }]
</script>

<template>
    <ul v-if="hadir.length" class="max-h-[50vh] space-y-3 overflow-y-auto">
        <li v-for="h in hadir" :key="h.id" class="flex items-center gap-3 text-sm">
            <IkonWarna :ikon="warnaHadir" class="shrink-0 text-[32px]" />
            <div class="min-w-0 flex-1">
                <p class="break-words font-medium">{{ h.nama }}</p>
                <p class="text-[#5F5A75] dark:text-[#B4AFCA]">{{ h.kelas }}</p>
            </div>
            <span class="tabular-nums">{{ h.masa }}</span>
        </li>
    </ul>
    <div v-else>
        <p class="text-sm">Belum ada pelajar diimbas hari ini.</p>
        <Link href="/guru/imbas-qr" class="mt-4 grid h-12 place-items-center rounded-full bg-purple-900 px-6 font-semibold text-white active:scale-[.98] dark:bg-violet-600">Imbas QR</Link>
    </div>
</template>
