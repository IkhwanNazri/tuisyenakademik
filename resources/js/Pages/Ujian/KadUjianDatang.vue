<script setup>
// Satu ujian akan datang: helaian kalendar di kiri, butiran di kanan.
import { computed } from 'vue'
import { ikonJam } from '../../ikon/biskit.js'
import Ikon from '../../Components/Ikon.vue'
import { dariKunci, kunciTarikh } from '../../composables/kelas.js'

const props = defineProps({ ujian: { type: Object, required: true } }) // { id, nama, subjek, tarikh, masa, nota }

const tarikh = computed(() => dariKunci(props.ujian.tarikh))
const tulis = (pilihan) => tarikh.value.toLocaleDateString('ms-MY', pilihan)

const lagi = computed(() => {
    const hari = Math.round((tarikh.value - dariKunci(kunciTarikh(new Date()))) / 86400000)
    if (hari <= 0) return 'Hari ini'
    return hari === 1 ? 'Esok' : `${hari} hari lagi`
})
</script>

<template>
    <li class="kad-kilat flex items-center gap-4 p-4">
        <p class="w-[68px] shrink-0 overflow-hidden rounded-2xl bg-[#EFE7FD] text-center text-[#3B0F80] dark:bg-white/10 dark:text-white">
            <span class="block bg-[#5B21B6] py-1 text-xs font-semibold text-white">{{ tulis({ month: 'short' }) }}</span>
            <span class="block pt-1 text-[28px] font-bold leading-none tabular-nums">{{ tarikh.getDate() }}</span>
            <span class="block pb-1.5 text-xs font-medium">{{ tulis({ weekday: 'long' }) }}</span>
        </p>
        <div class="min-w-0 flex-1">
            <div class="flex items-start justify-between gap-2">
                <h3 class="min-w-0 break-words font-semibold leading-snug">{{ ujian.subjek }}</h3>
                <span class="shrink-0 rounded-full bg-[#FFD84D] px-2.5 py-1 text-xs font-bold text-[#241A3D]">{{ lagi }}</span>
            </div>
            <p class="text-sm">{{ ujian.nama }}</p>
            <p v-if="ujian.masa" class="mt-1 flex items-center gap-1.5 text-sm font-medium"><Ikon :ikon="ikonJam" class="text-purple-700 dark:text-purple-300" />{{ ujian.masa }}</p>
            <p v-if="ujian.nota" class="mt-1 text-pretty text-sm text-[#5F5A75] dark:text-[#B4AFCA]">{{ ujian.nota }}</p>
        </div>
    </li>
</template>
