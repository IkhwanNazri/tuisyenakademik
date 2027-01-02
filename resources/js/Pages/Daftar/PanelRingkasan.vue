<script setup>
import { computed } from 'vue'
import CountUp from '../../Components/CountUp.vue'
import BintangLapan from './BintangLapan.vue'
import JalurMinggu from './JalurMinggu.vue'

// Panel kanan (desktop): kad pelajar yang terisi sendiri semasa borang diisi.
const props = defineProps({
    kelas: { type: Object, default: null },
    namaPelajar: { type: String, default: '' },
    bayaran: { type: Number, required: true },
    pelajarLama: { type: Boolean, default: false },
    bilSubjek: { type: Number, default: 0 },
    putaran: { type: Number, required: true },
    sesi: { type: Number, required: true },
})

const logo = '/images/logo-pwa.webp'

const pecahan = computed(() => [
    { label: 'Pendaftaran', nilai: props.pelajarLama ? 0 : props.kelas?.pendaftaran ?? 0 },
    { label: 'Buku & Modul', nilai: props.kelas?.modul ?? 0 },
    { label: 'Yuran bulan pertama', nilai: (props.kelas?.yuran ?? 0) * (props.kelas?.harga_subjek ? Math.max(1, props.bilSubjek) : 1) },
])
</script>

<template>
    <aside class="squircle [--jejari:36px] relative isolate flex flex-col justify-between kilat-ungu overflow-hidden p-8 text-white">
        <!-- Bintang logo sebagai hiasan: berpusing setiap kali langkah bertukar -->
        <div class="pointer-events-none absolute -right-[220px] top-44 -z-10 size-[440px]" aria-hidden="true">
            <div class="absolute inset-0"><BintangLapan :putaran="putaran" class="size-full text-[#FFD328]" /></div>
            <div class="absolute inset-[14%]"><BintangLapan :putaran="-putaran" class="size-full text-white/40" /></div>
            <div class="absolute inset-[28%]"><BintangLapan :putaran="putaran" class="size-full text-white/25" /></div>
        </div>

        <div>
            <a href="/" class="block w-fit"><img :src="logo" alt="Pusat Tuisyen Akademik Terbilang" class="h-20 brightness-0 invert" /></a>
            <p class="mt-8 max-w-[11ch] text-4xl font-semibold leading-[1.1] tracking-[-.03em]">Jom belajar sama-sama.</p>
        </div>

        <!-- KAD PELAJAR -->
        <div class="kad-pelajar squircle [--jejari:28px] mt-8 bg-white text-[#24124F]">
            <div class="p-6">
                <p class="line-clamp-2 break-words text-2xl font-semibold leading-tight tracking-[-.02em]" :class="{ 'text-[#6F668F]': !namaPelajar }">
                    {{ namaPelajar || 'Nama pelajar' }}
                </p>
                <p class="mt-1 text-[#5C5280]">{{ kelas ? `${kelas.nama}, sesi ${sesi}` : 'Belum pilih kelas' }}</p>

                <JalurMinggu :hari="kelas?.hari ?? []" class="mt-5" />
                <p class="mt-2 min-h-5 text-sm font-medium">{{ kelas?.masa }}</p>
            </div>

            <div class="garis-koyak" aria-hidden="true"></div>

            <div class="p-6">
                <dl class="space-y-1.5 text-sm">
                    <div v-for="p in pecahan" :key="p.label" class="flex justify-between">
                        <dt class="text-[#5C5280]">{{ p.label }}</dt>
                        <dd>RM<CountUp :ke="p.nilai" :tempoh="500" /></dd>
                    </div>
                </dl>
                <div class="mt-4 flex items-end justify-between">
                    <p class="pb-1 text-sm font-medium">Jumlah bayaran</p>
                    <p class="text-4xl font-semibold leading-none tracking-[-.03em]">RM<CountUp :ke="bayaran" :tempoh="600" /></p>
                </div>
            </div>
        </div>
    </aside>
</template>

<style scoped>
.kad-pelajar { box-shadow: 0 24px 48px -20px rgba(16, 17, 60, .6); }

/* Garis koyak tiket: putus-putus dengan takuk bulat di kiri dan kanan */
.garis-koyak {
    position: relative;
    margin: 0 22px;
    border-top: 2px dashed #D2C7EE;
}
.garis-koyak::before,
.garis-koyak::after {
    content: '';
    position: absolute;
    top: -13px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #43209C;
}
.garis-koyak::before { left: -34px; }
.garis-koyak::after { right: -34px; }
</style>
