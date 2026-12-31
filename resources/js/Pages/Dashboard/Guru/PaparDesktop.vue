<script setup>
// Dashboard guru di desktop: susunan papan sama seperti ibu bapa, tanpa bayaran
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { ikonKalendar, ikonPelajar, ikonQr } from '../../../ikon/biskit.js'
import SenaraiHadir from '../../Guru/SenaraiHadir.vue'
import SenaraiKelas from '../../Guru/SenaraiKelas.vue'
import KadKelasAkanDatang from '../IbuBapa/KadKelasAkanDatang.vue'
import KadKapsul from '../Papan/KadKapsul.vue'
import KadStatistik from '../Papan/KadStatistik.vue'
import KalenderMini from '../Papan/KalenderMini.vue'
import KepalaPapan from '../Papan/KepalaPapan.vue'
import { KAD_PUTIH } from '../Papan/utiliti'
import '../Papan/papan-pemuka.css'

const props = defineProps({ papan: { type: Object, required: true } })

const nama = usePage().props.auth.user.name

const TINDAKAN = [
    { label: 'Imbas QR', href: '/guru/imbas-qr', ikon: ikonQr, gaya: 'butang-ungu' },
    { label: 'Pelajar', href: '/guru/pelajar', ikon: ikonPelajar, gaya: 'butang-kaca' },
    { label: 'Jadual', href: '/guru/jadual', ikon: ikonKalendar, gaya: 'butang-kaca' },
]

const statistik = computed(() => {
    const { jumlahPelajar, hadirHariIni, kelas } = props.papan
    return [
        { kunci: 'pelajar', tajuk: 'Pelajar saya', nilai: jumlahPelajar, unit: 'orang', href: '/guru/pelajar', nota: { arah: 'sama', nilai: kelas.length, teks: 'kelas diajar' } },
        { kunci: 'hadir', tajuk: 'Hadir hari ini', nilai: hadirHariIni.length, unit: 'orang', nota: { arah: 'sama', nilai: jumlahPelajar, teks: 'jumlah pelajar' } },
    ]
})
</script>

<template>
    <div class="papan-pemuka pb-2 text-[#1E1B3A] dark:text-[#EEEBFA]">
        <div class="bentuk-bekas grid gap-5 bg-white/40 p-5 ring-1 ring-white/70 dark:bg-white/[.02] dark:ring-white/[.06] lg:p-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="min-w-0 space-y-5">
                <KepalaPapan :tindakan="TINDAKAN" />
                <KadKelasAkanDatang :kelas="papan.kelasAkanDatang" :nama="nama" url-jadual="/guru/jadual" />

                <div class="grid grid-cols-12 gap-4">
                    <div v-for="(kad, i) in statistik" :key="kad.kunci" data-kad class="kad-masuk bentuk-kad col-span-6" :style="{ '--k': i }">
                        <KadStatistik :kad="kad" :indeks="i" />
                    </div>
                    <div data-kad class="kad-masuk bentuk-kad col-span-12 min-w-0" style="--k: 2"><KadKapsul :kalender="papan.kalendar" /></div>
                    <section data-kad :class="KAD_PUTIH" class="kad-masuk col-span-12" style="--k: 3">
                        <h2 class="mb-3 text-[16px] font-semibold">Kelas saya</h2>
                        <SenaraiKelas :kelas="papan.kelas" />
                    </section>
                </div>
            </div>

            <aside class="grid content-start gap-5 md:grid-cols-2 xl:grid-cols-1">
                <section aria-label="Kalendar kelas" :class="KAD_PUTIH" class="!h-auto"><KalenderMini :acara="papan.kalendar" /></section>
                <section :class="KAD_PUTIH" class="!h-auto">
                    <h2 class="mb-3 text-[16px] font-semibold">Hadir hari ini</h2>
                    <SenaraiHadir :hadir="papan.hadirHariIni" />
                </section>
            </aside>
        </div>
    </div>
</template>
