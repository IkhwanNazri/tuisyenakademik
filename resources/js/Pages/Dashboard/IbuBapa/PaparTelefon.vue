<script setup>
// Dashboard ibu bapa di telefon: gaya app, menu lain di nav bawah (NavIbuBapa.vue)
import { Link } from '@inertiajs/vue3'
import { faWallet } from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import PilihAnak from '../../../Components/PilihAnak.vue'
import BannerPromosi from './BannerPromosi.vue'
import KadKelasAkanDatang from './KadKelasAkanDatang.vue'
import YuranSetahun from './YuranSetahun.vue'
import SenaraiKehadiran from './SenaraiKehadiran.vue'
import SenaraiAktiviti from './SenaraiAktiviti.vue'
import { rm } from '../../../composables/format.js'

defineProps({
    anak: { type: Array, required: true },
    semasa: { type: Object, default: null }, // anak yang dipilih
    jumlahBayaran: { type: Number, required: true },
    tahun: { type: Number, required: true },
    transaksi: { type: Array, required: true },
    banner: { type: Array, required: true },
})
const dipilih = defineModel({ type: Number })

const bukaQr = () => window.dispatchEvent(new Event('buka-qr'))

const MENU = [
    { label: 'Bayar', gambar: 'card', href: '/user/bayaran', is: Link },
    { label: 'Kad scan', gambar: 'qr', is: 'button' },
    { label: 'Ujian', gambar: 'book', href: '/user/peperiksaan', is: 'a' },
    { label: 'Sejarah', gambar: 'history', href: '/user/sejarah', is: 'a' },
]
</script>

<template>
    <div class="space-y-5 text-[#2A2440] dark:text-[#EEEBFA]">
        <!-- Ikon sahaja, tanpa kad -->
        <nav aria-label="Menu utama" class="grid grid-cols-4">
            <component
                :is="m.is" v-for="m in MENU" :key="m.label" :href="m.href" :type="m.is === 'button' ? 'button' : undefined"
                class="ikon-menu flex flex-col items-center gap-2 rounded-2xl py-2 text-sm font-semibold"
                v-on="m.is === 'button' ? { click: bukaQr } : {}"
            >
                <img :src="`/images/ikon/${m.gambar}.png`" alt="" class="size-14" :class="m.gambar === 'qr' && 'dark:invert'">
                {{ m.label }}
            </component>
        </nav>

        <BannerPromosi :senarai="banner" />

        <template v-if="semasa">
            <PilihAnak v-model="dipilih" :anak="anak" />

            <KadKelasAkanDatang :key="dipilih" :kelas="semasa.kelasAkanDatang" :nama="semasa.nama" />

            <section class="kad-kaca p-5">
                <h2 class="break-words text-lg font-semibold">{{ semasa.nama }}</h2>
                <p class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">{{ semasa.kelas }}</p>
                <SenaraiKehadiran :kehadiran="semasa.kehadiran" class="mt-4" />
            </section>

            <section class="kad-kaca p-5">
                <h2 class="mb-3 text-lg font-semibold">Yuran {{ tahun }}</h2>
                <YuranSetahun :status="semasa.statusBulanan" />
            </section>
        </template>

        <section class="kad-dompet relative overflow-hidden p-6 text-white">
            <FontAwesomeIcon :icon="faWallet" class="pointer-events-none absolute -right-6 -top-6 rotate-12 text-[150px] text-white/10" aria-hidden="true" />
            <p class="relative">Jumlah bayaran berjaya</p>
            <p class="relative mt-1 text-[2.75rem] font-bold leading-tight tracking-tight tabular-nums">{{ rm(jumlahBayaran) }}</p>
        </section>

        <a href="/daftar" class="grid h-12 place-items-center rounded-full bg-white/80 font-semibold text-purple-900 active:scale-[.98] dark:bg-white/10 dark:text-purple-200">Daftar anak lain</a>

        <section class="kad-kaca p-5">
            <h2 class="text-lg font-semibold">Aktiviti terkini</h2>
            <SenaraiAktiviti :transaksi="transaksi" />
        </section>
    </div>
</template>

<style scoped>
.kad-dompet {
    border-radius: 32px;
    background: linear-gradient(145deg, #8B5CF6 0%, #5B21B6 55%, #2E1065 100%);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, .35), 0 26px 44px -28px rgba(76, 29, 149, .95);
}
@supports (corner-shape: squircle) {
    .kad-dompet { border-radius: 58px; corner-shape: squircle; }
}
.ikon-menu { transition: transform .12s ease; }
.ikon-menu:active { transform: scale(.92); }
.ikon-menu:focus-visible { outline: 3px solid #A78BFA; }
</style>
