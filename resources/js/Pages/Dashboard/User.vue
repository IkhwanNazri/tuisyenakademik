<script setup>
/**
 * Dashboard ibu bapa. Telefon dan desktop ada paparan berbeza.
 * Data: DashboardController@user
 */
import { computed } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'
import PopupYuran from '../../Components/PopupYuran.vue'
import KadApp from './IbuBapa/KadApp.vue'
import KadIc from './IbuBapa/KadIc.vue'
import HeroTelefon from './IbuBapa/HeroTelefon.vue'
import PaparTelefon from './IbuBapa/PaparTelefon.vue'
import PaparDesktop from './IbuBapa/PaparDesktop.vue'
import { useAlertKelas } from '../../composables/useAlertKelas.js'
import { useAnakDipilih } from '../../composables/useAnakDipilih.js'
import { useIsMobile } from '../../composables/useIsMobile.js'
import { useTutorial } from '../../composables/useTutorial.js'
import { rm } from '../../composables/format.js'

const props = defineProps({
    anak: { type: Array, required: true }, // [{ daftar_id, pelajar_id, nama, kelas, bakiDaftar, statusBulanan, yuran, kehadiran }]
    tahun: { type: Number, required: true },
    jumlahBayaran: { type: Number, required: true },
    kunciPopup: { type: String, required: true },
    kalendar: { type: Array, required: true },
    transaksi: { type: Array, required: true },
    banner: { type: Array, required: true }, // diurus di /panel/banner
})

const telefon = useIsMobile()
useTutorial(telefon)

const { yuranBelum } = useAlertKelas()
const { dipilih, semasa } = useAnakDipilih(() => props.anak)

// Banner dan popup hanya untuk anak yang dipilih. Anak lain: notis di loceng sahaja
const yuranAnak = computed(() => yuranBelum.value.filter((y) => y.daftar_id === dipilih.value))
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout title="Dashboard" :penuh="telefon" :tanpa-alert="telefon">
        <HeroTelefon v-if="telefon" v-model="dipilih" :anak="anak" />
        <div :class="telefon ? 'lembaran relative z-10 -mt-6 min-h-full space-y-4 px-4 pb-32 pt-4' : 'space-y-5'">
            <PopupYuran v-if="yuranAnak.length" :tanpa-banner="telefon" :senarai="yuranAnak" :kunci="kunciPopup" />
            <p v-if="!anak.length" class="rounded-2xl bg-amber-100 p-4 text-sm text-amber-950">
                Tiada rekod pelajar lagi. Rekod akan muncul selepas pembayaran pendaftaran berjaya.
            </p>

            <Link
                v-for="a in anak.filter((x) => x.bakiDaftar > 0)" :key="a.daftar_id" href="/user/bayaran"
                class="flex items-center justify-between gap-3 rounded-2xl bg-amber-100 p-4 text-amber-950"
            >
                <span class="min-w-0 text-sm">Baki pendaftaran <strong class="break-words">{{ a.nama }}</strong> wajib dibayar</span>
                <span class="shrink-0 text-lg font-bold tabular-nums">{{ rm(a.bakiDaftar) }} &rsaquo;</span>
            </Link>

            <KadIc />
            <KadApp />
            <PaparTelefon v-if="telefon" :anak="anak" :semasa="semasa" :tahun="tahun" :banner="banner" :kalendar="kalendar" />
            <PaparDesktop v-else v-model="dipilih" :anak="anak" :semasa="semasa" :jumlah-bayaran="jumlahBayaran" :tahun="tahun" :transaksi="transaksi" :kalendar="kalendar" />
        </div>
    </AppLayout>
</template>

<style scoped>
/* Lembaran putih naik menutup hero */
.lembaran { border-radius: 30px 30px 0 0; background: #F8F5FD; }
.dark .lembaran { background: #0F0E17; }
</style>

<style>
/* Helaian yang dibuka semasa tutorial (contoh: cara pasang iPhone) mesti boleh ditekan */
.driver-active dialog[open], .driver-active dialog[open] * { pointer-events: auto; }
.tutorial-pop.driver-popover { border-radius: 22px; padding: 18px; color: #29233F; font-family: inherit; }
.tutorial-pop .driver-popover-title { font-family: inherit; font-size: 18px; }
.tutorial-pop .driver-popover-description { font-family: inherit; font-size: 15px; }
.tutorial-pop .driver-popover-footer button { min-height: 40px; padding: 0 14px; border: 0; border-radius: 999px; background: #F3EFFA; color: #29233F; font-size: 14px; font-weight: 600; text-shadow: none; }
.tutorial-pop .driver-popover-footer .driver-popover-next-btn { background: #43209C; color: #fff; }
</style>
