<script setup>
import CountUp from '../../Components/CountUp.vue'
import BintangLapan from './BintangLapan.vue'
import JalurMinggu from './JalurMinggu.vue'

// Panel kiri (desktop): bintang logo dengan jumlah bayaran, dan kelas yang dipilih.
defineProps({
    kelas: { type: Object, default: null },
    bayaran: { type: Number, required: true },
    labelBayaran: { type: String, required: true },
    putaran: { type: Number, required: true },
})

const logo = '/images/logo-pwa.webp'
</script>

<template>
    <aside class="squircle [--jejari:36px] flex flex-col bg-[#373A96] p-8 text-white">
        <a href="/" class="w-fit"><img :src="logo" alt="Pusat Tuisyen Akademik Terbilang" class="h-20 brightness-0 invert" /></a>

        <BintangLapan :putaran="putaran" class="mx-auto my-auto aspect-square w-full max-w-[280px] text-[#FFD84D]">
            <p class="text-5xl font-semibold tracking-[-.03em] text-white">RM<CountUp :ke="bayaran" :tempoh="600" /></p>
            <p class="mx-auto mt-2 max-w-[130px] text-sm text-white/85">{{ labelBayaran }}</p>
        </BintangLapan>

        <div v-if="kelas">
            <p class="text-2xl font-semibold tracking-[-.02em]">{{ kelas.nama }}</p>
            <JalurMinggu :hari="kelas.hari" gelap class="mt-4" />
            <p class="mt-3 text-sm text-white/85">{{ kelas.masa }}</p>
        </div>
        <p v-else class="text-lg text-white/85">Pilih kelas untuk lihat jadual dan jumlah bayaran.</p>
    </aside>
</template>
