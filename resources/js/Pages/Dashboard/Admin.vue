<script setup>
/**
 * Dashboard admin. Telefon: Admin/PaparTelefon.vue, sama gaya dengan ibu bapa. Desktop: susunan dan kad sama dengan sistem laporan pegawai bertugas.
 * Data: DashboardController@admin -> App\Services\PapanAdmin
 *
 *  | Salam + jam + butang                         | | Kalendar          |
 *  | 4 kad statistik (kad pertama ungu penuh)     | | Belum bayar yuran |
 *  | Kelas minggu ini        | Yuran bulan ini    | | Peringatan        |
 *  | Transaksi terkini       | Tolok kutipan      | |                   |
 */
import { computed } from 'vue'
import { Head } from '@inertiajs/vue3'
import { ikonDuit, ikonQr, ikonTambahOrang } from '../../ikon/biskit.js'
import AppLayout from '../../Layouts/AppLayout.vue'
import HeroAdmin from './Admin/HeroAdmin.vue'
import PaparTelefon from './Admin/PaparTelefon.vue'
import KepalaPapan from './Papan/KepalaPapan.vue'
import KadStatistik from './Papan/KadStatistik.vue'
import KadKapsul from './Papan/KadKapsul.vue'
import KadRingkasan from './Papan/KadRingkasan.vue'
import KadSorotan from './Papan/KadSorotan.vue'
import KadTolok from './Papan/KadTolok.vue'
import KalenderMini from './Papan/KalenderMini.vue'
import PanelSenarai from './Papan/PanelSenarai.vue'
import KadPeringatan from './Papan/KadPeringatan.vue'
import './Papan/papan-pemuka.css'
import { useIsMobile } from '../../composables/useIsMobile.js'

const props = defineProps({ papan: { type: Object, required: true } })

const telefon = useIsMobile()

const TINDAKAN = [
    { label: 'Tambah pendaftaran', href: '/panel/pendaftaran', ikon: ikonTambahOrang, gaya: 'butang-ungu' },
    { label: 'Imbas QR', href: '/panel/imbas-qr', ikon: ikonQr, gaya: 'butang-kaca' },
    { label: 'Rekod bayaran', href: '/panel/transaksi', ikon: ikonDuit, gaya: 'butang-kaca' },
]

const tolok = computed(() => ({
    tajuk: 'Kemajuan kutipan',
    label: ['Selesai', 'Separuh', 'Belum'],
    nilai: [props.papan.yuran.selesai, props.papan.yuran.separuh, props.papan.yuran.belum],
    utama: 'selesai',
}))
</script>

<template>
    <Head title="Dashboard Admin" />

    <AppLayout title="Dashboard" :penuh="telefon">
        <template v-if="telefon">
            <HeroAdmin :kalendar="papan.kalendar" />
            <PaparTelefon :papan="papan" :tolok="tolok" class="lembaran relative z-10 -mt-6 min-h-full px-4 pb-32 pt-4" />
        </template>
        <div v-else class="papan-pemuka pb-2 text-[#1E1B3A] dark:text-[#EEEBFA]">
            <div class="bentuk-bekas grid gap-5 bg-white/40 p-3 ring-1 ring-white/70 dark:bg-white/[.02] dark:ring-white/[.06] sm:p-5 lg:p-6 2xl:grid-cols-[minmax(0,1fr)_340px]">
                <div class="min-w-0 space-y-5">
                    <KepalaPapan :tindakan="TINDAKAN" />

                    <div class="grid grid-cols-12 gap-4">
                        <div v-for="(kad, i) in papan.statistik" :key="kad.kunci" data-kad class="kad-masuk bentuk-kad col-span-12 sm:col-span-6 xl:col-span-3" :style="{ '--k': i }">
                            <KadStatistik :kad="kad" :indeks="i" />
                        </div>
                        <div data-kad class="kad-masuk bentuk-kad col-span-12 min-w-0 lg:col-span-8" style="--k: 4"><KadKapsul :kalender="papan.kalendar" /></div>
                        <div data-kad class="kad-masuk bentuk-kad col-span-12 min-w-0 lg:col-span-4" style="--k: 5"><KadRingkasan :yuran="papan.yuran" /></div>
                        <div data-kad class="kad-masuk bentuk-kad col-span-12 min-w-0 lg:col-span-8" style="--k: 6"><KadSorotan :senarai="papan.transaksi" /></div>
                        <div data-kad class="kad-masuk bentuk-kad col-span-12 min-w-0 lg:col-span-4" style="--k: 7"><KadTolok :tolok="tolok" /></div>
                    </div>
                </div>

                <aside class="bentuk-kad grid content-start gap-5 bg-[#EDE7FB]/40 p-3 ring-1 ring-white/70 dark:bg-white/[.02] dark:ring-white/[.06] sm:p-5 md:grid-cols-2 2xl:grid-cols-1">
                    <section aria-label="Kalendar kelas" class="bentuk-kad bg-white/75 p-5 ring-1 ring-white/80 dark:bg-[#1A1826] dark:ring-white/[.06]">
                        <KalenderMini :acara="papan.kalendar" />
                    </section>
                    <div class="space-y-5">
                        <PanelSenarai :senarai="papan.tertunggak" />
                        <KadPeringatan :peringatan="papan.peringatan" />
                    </div>
                </aside>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
/* Lembaran putih naik menutup hero */
.lembaran { border-radius: 30px 30px 0 0; background: #F8F5FD; }
.dark .lembaran { background: #0F0E17; }
</style>
