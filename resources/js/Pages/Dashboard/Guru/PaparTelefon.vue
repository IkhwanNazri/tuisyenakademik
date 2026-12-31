<script setup>
// Home guru di telefon: banner, ikon pintasan, kelas akan datang, kelas saya
import { ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { warnaHadir, warnaJadual, warnaPelajar, warnaQr } from '../../../ikon/warna.js'
import Helaian from '../../../Components/Helaian.vue'
import IkonWarna from '../../../Components/IkonWarna.vue'
import SenaraiHadir from '../../Guru/SenaraiHadir.vue'
import SenaraiKelas from '../../Guru/SenaraiKelas.vue'
import BannerPromosi from '../IbuBapa/BannerPromosi.vue'
import KadKelasAkanDatang from '../IbuBapa/KadKelasAkanDatang.vue'

defineProps({ papan: { type: Object, required: true } })

const nama = usePage().props.auth.user.name
const hadir = ref(null)

// href = halaman, buka = helaian
const IKON = [
    { label: 'Imbas QR', ikon: warnaQr, href: '/guru/imbas-qr' },
    { label: 'Hadir', ikon: warnaHadir, buka: () => hadir.value.buka() },
    { label: 'Pelajar', ikon: warnaPelajar, href: '/guru/pelajar' },
    { label: 'Jadual', ikon: warnaJadual, href: '/guru/jadual' },
]
</script>

<template>
    <div class="space-y-3.5 text-[#2A2440] dark:text-[#EEEBFA]">
        <BannerPromosi :senarai="papan.banner" />

        <nav aria-label="Menu utama" class="grid grid-cols-4">
            <component
                :is="m.href ? Link : 'button'" v-for="m in IKON" :key="m.label"
                :href="m.href" :type="m.href ? undefined : 'button'"
                class="ikon-menu flex flex-col items-center gap-1.5 rounded-2xl py-1.5 text-[13px] font-semibold"
                v-on="m.buka ? { click: m.buka } : {}"
            >
                <IkonWarna :ikon="m.ikon" class="block text-[46px]" />
                {{ m.label }}
            </component>
        </nav>

        <KadKelasAkanDatang :kelas="papan.kelasAkanDatang" :nama="nama" url-jadual="/guru/jadual" />

        <section class="kad-kilat p-5">
            <h2 class="mb-3 text-lg font-semibold">Kelas saya</h2>
            <SenaraiKelas :kelas="papan.kelas" />
        </section>

        <Helaian ref="hadir" tajuk="Hadir hari ini" :sub="`${papan.hadirHariIni.length} daripada ${papan.jumlahPelajar} pelajar`">
            <SenaraiHadir :hadir="papan.hadirHariIni" />
        </Helaian>
    </div>
</template>

<style scoped>
.ikon-menu { transition: transform .12s ease; }
.ikon-menu:active { transform: scale(.92); }
.ikon-menu:focus-visible { outline: 3px solid #A78BFA; }
</style>
