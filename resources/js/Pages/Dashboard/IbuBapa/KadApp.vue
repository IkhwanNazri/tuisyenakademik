<script setup>
// Ajakan di Home: hidupkan notification, atau pasang app. Ditutup = tidak keluar selama 14 hari.
import { computed, ref } from 'vue'
import CaraPasangIphone from '../../../Components/CaraPasangIphone.vue'
import Ikon from '../../../Components/Ikon.vue'
import { ikonLoceng } from '../../../ikon/biskit.js'
import { useNotifikasi } from '../../../composables/useNotifikasi.js'
import { usePasang } from '../../../composables/usePasang.js'

const TUTUP = 'kad-app-ditutup'
const HARI_14 = 14 * 24 * 60 * 60 * 1000

const { status, ralat, hidupkan } = useNotifikasi()
const { jemputan, pasang } = usePasang()
const cara = ref(null)
const ditutup = ref(Date.now() - Number(localStorage.getItem(TUTUP)) < HARI_14)
const sibuk = ref(false)

const kad = computed(() => {
    if (ditutup.value) return null
    if (status.value === 'mati') return { tajuk: 'Jangan terlepas kelas', isi: 'Terima peringatan kelas dan yuran di telefon ini.', butang: 'Hidupkan notification', tekan: hidupkan }
    if (status.value === 'pasang') return { tajuk: 'Letak app di Home Screen', isi: 'Lebih cepat dibuka, dan boleh terima notification.', butang: 'Tunjuk cara', tekan: () => cara.value.buka() }
    if (jemputan.value) return { tajuk: 'Letak app di Home Screen', isi: 'Lebih cepat dibuka, tanpa cari laman lagi.', butang: 'Pasang app', tekan: pasang }
    return null
})

const tekan = async () => {
    sibuk.value = true
    try { await kad.value.tekan() } finally { sibuk.value = false }
}
const tutup = () => {
    localStorage.setItem(TUTUP, Date.now())
    ditutup.value = true
}
</script>

<template>
    <section v-if="kad" data-tour="notifikasi" class="kad-app relative flex items-center gap-4 overflow-hidden rounded-3xl p-4 pr-12 text-white">
        <span class="loceng grid size-12 shrink-0 place-items-center rounded-2xl bg-[#FFD02E] text-[26px] text-[#3A2600]"><Ikon :ikon="ikonLoceng" :tebal="2" /></span>
        <div class="min-w-0 flex-1">
            <h2 class="text-[17px] font-semibold leading-snug">{{ kad.tajuk }}</h2>
            <p class="text-sm text-white/90">{{ kad.isi }}</p>
            <p v-if="ralat" role="alert" class="mt-1 text-sm font-medium text-[#FFD9A8]">{{ ralat }}</p>
            <button type="button" :disabled="sibuk" class="mt-3 h-11 rounded-full bg-white px-5 text-[15px] font-semibold text-[#4A1A96] active:scale-[.97] disabled:opacity-70" @click="tekan">{{ kad.butang }}</button>
        </div>
        <button type="button" class="absolute right-1 top-1 grid size-11 place-items-center text-2xl leading-none text-white/90" aria-label="Tutup" @click="tutup">&times;</button>
    </section>
    <CaraPasangIphone ref="cara" />
</template>

<style scoped>
.kad-app { background: radial-gradient(80% 120% at 95% 0, #8B4DE0, transparent 65%), linear-gradient(160deg, #5B1FA8, #3B0F80); }
.loceng { transform-origin: 50% 20%; animation: loceng 1s .8s ease-in-out; }
button { transition: transform .12s ease; }
button:focus-visible { outline: 3px solid #FFD02E; outline-offset: 2px; }
@keyframes loceng { 20% { transform: rotate(14deg); } 40% { transform: rotate(-11deg); } 60% { transform: rotate(7deg); } 80% { transform: rotate(-4deg); } }
@media (prefers-reduced-motion: reduce) { .loceng { animation: none; } }
</style>
