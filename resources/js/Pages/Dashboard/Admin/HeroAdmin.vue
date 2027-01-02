<script setup>
// Kepala ungu admin di telefon: salam dan kelas seterusnya
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import KepalaHero from '../IbuBapa/KepalaHero.vue'
import { bilaKelas, kunciTarikh, namaPendek } from '../../../composables/kelas.js'

const props = defineProps({ kalendar: { type: Array, required: true } }) // ikut tarikh

const nama = computed(() => namaPendek(usePage().props.auth.user.name))

// Semua kelas pada hari kelas yang terdekat
const seterusnya = computed(() => {
    const akanDatang = props.kalendar.filter((a) => a.jenis === 'kelas' && a.tarikh >= kunciTarikh(new Date()))
    return akanDatang.filter((a) => a.tarikh === akanDatang[0].tarikh)
})
// Beberapa kelas pada waktu berlainan: sebut hari sahaja
const bila = computed(() => {
    const [k] = seterusnya.value
    return bilaKelas({ tarikh: k.tarikh, masa: seterusnya.value.length === 1 ? k.sub : '' })
})
</script>

<template>
    <KepalaHero>
        <h1 class="text-2xl font-bold leading-[1.35] tracking-tight">Hai, <span class="sorot bg-[#FFD84D] text-[#241A3D]">{{ nama }}</span></h1>

        <div v-if="seterusnya.length" class="mt-1.5">
            <p class="text-lg font-semibold leading-[1.45]">
                <span class="sorot bg-white text-purple-900">{{ seterusnya.length }} kelas</span>
                <span class="relative mt-1 block w-fit whitespace-nowrap text-[1.375rem] font-bold leading-tight text-[#FFD84D]">{{ bila }}
                    <svg viewBox="0 0 120 10" preserveAspectRatio="none" aria-hidden="true" class="absolute -bottom-2 left-0 h-2.5 w-full"><path class="garis" pathLength="1" d="M3 6.500C34 2.500 78 2.500 117 5" fill="none" stroke="#FFD84D" stroke-width="3.500" stroke-linecap="round" /></svg>
                </span>
            </p>
            <p class="mt-2.5 text-sm leading-snug text-white/90"><span v-for="k in seterusnya" :key="k.id" class="block">{{ k.tajuk }}</span></p>
        </div>
        <p v-else class="mt-2 text-lg font-semibold leading-snug text-[#FFD84D]">Belum ada kelas dalam jadual</p>
    </KepalaHero>
</template>
