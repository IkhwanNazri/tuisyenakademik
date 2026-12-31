<script setup>
// Satu kelas dalam garis masa. Warna ikut anak.
import { computed } from 'vue'
import Ikon from '../../Components/Ikon.vue'
import IkonHias from '../../Components/IkonHias.vue'
import { ikonBukuBuka, ikonJam, ikonPelajar, ikonPembesar } from '../../ikon/biskit.js'
import { namaPendek } from '../../composables/kelas.js'

const props = defineProps({
    kelas: { type: Object, required: true }, // dari useJadualMinggu
    sedang: { type: Boolean, default: false }, // kelas sedang berjalan
})

const sempit = window.innerWidth < 360 // telefon paling kecil
// Guru: tiada nama anak, jadi nama kelas jadi tajuk
const tajuk = computed(() => {
    if (props.kelas.acara) return props.kelas.acara
    return props.kelas.anak.nama ? namaPendek(props.kelas.anak.nama) : props.kelas.anak.kelas
})
const sub = computed(() => {
    if (props.kelas.acara) return ''
    return props.kelas.anak.nama ? props.kelas.anak.kelas : `${props.kelas.anak.bil_pelajar} pelajar`
})
const ikon = computed(() => {
    if (props.kelas.acara) return ikonPembesar
    return props.kelas.anak.kelas === 'Kelas Membaca' ? ikonBukuBuka : ikonPelajar
})
</script>

<template>
    <article class="kad-kilat kad flex items-center gap-2 p-3.5 min-[360px]:gap-3 min-[360px]:p-4" :class="`kad-${kelas.warna}`">
        <div class="min-w-0 flex-1">
            <h3 class="break-words text-lg font-bold leading-tight">{{ tajuk }}</h3>
            <p v-if="sub" class="text-sm">{{ sub }}</p>
            <p v-if="kelas.masa" class="mt-1.5 flex items-center gap-1 text-[13px] min-[360px]:gap-1.5 min-[360px]:text-sm tabular-nums text-[#5F5A75] dark:text-[#B4AFCA]"><Ikon :ikon="ikonJam" class="text-base" />{{ kelas.masa }}</p>
            <p v-if="sedang" class="mt-1 text-sm font-semibold text-emerald-700 dark:text-emerald-300">Sedang berjalan</p>
            <p v-if="kelas.topik" class="mt-1.5 text-pretty text-sm font-medium leading-snug">{{ kelas.topik }}<template v-if="kelas.nota">. {{ kelas.nota }}</template></p>
        </div>
        <IkonHias :ikon="ikon" :tema="kelas.warna" :saiz="sempit ? 40 : 54" />
    </article>
</template>

<style scoped>
.kad { background: linear-gradient(100deg, var(--warna), transparent 62%), linear-gradient(180deg, #fff 45%, #F8F5FD); }
.dark .kad { background: linear-gradient(100deg, var(--warna-gelap), transparent 70%), linear-gradient(180deg, #2A2640, #1D1A2C); }
.kad-ungu { --warna: #DCCBFF; --warna-gelap: #4A2F8F; }
.kad-kuning { --warna: #FFE3AC; --warna-gelap: #6B4A12; }
.kad-biru { --warna: #C5E2FF; --warna-gelap: #1F4A80; }
.kad-jambu { --warna: #FFD0E4; --warna-gelap: #7A2350; }
</style>
