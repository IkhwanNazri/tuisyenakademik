<script setup>
// Yuran bulan ini: tiga baris dengan bar nisbah
import { computed } from 'vue'
import { faCircleCheck, faCircleHalfStroke, faClock } from '@fortawesome/free-solid-svg-icons'
import IkonHias from '../../../Components/IkonHias.vue'
import { KAD_PUTIH, nombor } from './utiliti'
import { vKira } from './vKira'

const props = defineProps({
    yuran: { type: Object, required: true }, // { jumlah, selesai, separuh, belum }
})

const jubin = computed(() => {
    const y = props.yuran
    const senarai = [
        { nilai: y.selesai, label: 'Sudah bayar', ikon: faCircleCheck, tema: 'hijau', bar: 'bg-[linear-gradient(90deg,#6EE7B7,#059669)]' },
        { nilai: y.separuh, label: 'Bayar separuh', ikon: faCircleHalfStroke, tema: 'kuning', bar: 'bg-[linear-gradient(90deg,#FDE68A,#F59E0B)]' },
        { nilai: y.belum, label: 'Belum bayar', ikon: faClock, tema: 'merah', bar: 'bg-[linear-gradient(90deg,#FDA4AF,#E11D48)]' },
    ]
    // Bar: nisbah kepada semua pelajar
    const maks = Math.max(1, y.jumlah)
    return senarai.map(t => ({ ...t, peratus: Math.round((t.nilai / maks) * 100) }))
})
</script>

<template>
    <section :class="KAD_PUTIH">
        <h2 class="text-[16px] font-semibold">Yuran bulan ini</h2>
        <p class="mt-0.5 text-[12px] text-[#9C97B3] dark:text-[#8F8AA8]">{{ nombor(yuran.jumlah) }} pelajar perlu bayar</p>
        <ul class="mt-4 space-y-3">
            <li v-for="(t, ti) in jubin" :key="t.label" :style="{ '--k': ti }"
                class="baris-geser flex items-center gap-3 rounded-2xl bg-white/70 dark:bg-[#1A1826] ring-1 ring-white dark:ring-white/[.06] p-3">
                <IkonHias :ikon="t.ikon" :tema="t.tema" :saiz="42" />
                <div class="flex-1 min-w-0">
                    <div class="flex items-baseline justify-between gap-2">
                        <p class="text-[13px] font-medium text-[#3A3556] dark:text-[#C9C4DE] first-letter:uppercase truncate">
                            {{ t.label }}</p>
                        <p v-kira="t.nilai" class="text-[22px] font-semibold leading-none tabular-nums">{{ nombor(t.nilai)
                            }}</p>
                    </div>
                    <div class="mt-2 h-1.5 rounded-full bg-[#EEE9FB] dark:bg-white/10 overflow-hidden">
                        <div :class="['h-full rounded-full transition-[width] duration-500 bar-tumbuh', t.bar]"
                            :style="{ width: `${t.peratus}%` }"></div>
                    </div>
                </div>
            </li>
        </ul>
    </section>
</template>
