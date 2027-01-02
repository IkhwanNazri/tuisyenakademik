<script setup>
/**
 * Home ibu bapa di telefon: peringatan kecil, banner, ikon, kelas akan datang.
 * Semua ikut anak yang dipilih di hero (butang 1, 2).
 */
import { ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import {
    warnaBayar, warnaHadir, warnaLagi, warnaNotis, warnaQr, warnaSejarah, warnaUjian, warnaYuran,
} from '../../../ikon/warna.js'
import IkonWarna from '../../../Components/IkonWarna.vue'
import Helaian from '../../../Components/Helaian.vue'
import BannerPromosi from './BannerPromosi.vue'
import KadKelasAkanDatang from './KadKelasAkanDatang.vue'
import PeringatanKecil from './PeringatanKecil.vue'
import SenaraiKehadiran from './SenaraiKehadiran.vue'
import SusunAnak from './SusunAnak.vue'
import YuranSetahun from './YuranSetahun.vue'
import { useAlertKelas } from '../../../composables/useAlertKelas.js'
import { rm } from '../../../composables/format.js'
import { namaPendek } from '../../../composables/kelas.js'

defineProps({
    anak: { type: Array, required: true },
    semasa: { type: Object, default: null }, // anak yang dipilih
    tahun: { type: Number, required: true },
    banner: { type: Array, required: true },
    kalendar: { type: Array, required: true },
})

const { bilNotis } = useAlertKelas()
const kehadiran = ref(null)
const yuran = ref(null)
const lain = ref(null)
const isyarat = (nama) => () => window.dispatchEvent(new Event(nama))
const ulangTutorial = () => {
    lain.value.tutup()
    window.dispatchEvent(new Event('mula-tutorial'))
}

// href = halaman, buka = helaian. perluAnak: disorok jika belum ada anak
const IKON = [
    { label: 'Bayar', ikon: warnaBayar, href: '/user/bayaran', },
    { label: 'Kad scan', ikon: warnaQr, buka: isyarat('buka-qr') },
    { label: 'Kehadiran', ikon: warnaHadir, buka: () => kehadiran.value.buka(), perluAnak: true },
    { label: 'Yuran', ikon: warnaYuran, buka: () => yuran.value.buka(), perluAnak: true },
    { label: 'Ujian', ikon: warnaUjian, href: '/user/peperiksaan' },
    { label: 'Sejarah', ikon: warnaSejarah, href: '/user/sejarah' },
    { label: 'Notis', ikon: warnaNotis, buka: isyarat('buka-alert'), notis: true },
    { label: 'Lain-lain', ikon: warnaLagi, buka: () => lain.value.buka() },
]
</script>

<template>
    <div class="space-y-3.5 text-[#2A2440] dark:text-[#EEEBFA]">
        <PeringatanKecil v-if="semasa" :key="semasa.daftar_id" :anak="semasa" />

        <BannerPromosi :senarai="banner" />

        <nav aria-label="Menu utama" class="grid grid-cols-4 gap-y-1.5">
            <component
                :is="m.buka ? 'button' : Link" v-for="m in IKON.filter((x) => !x.perluAnak || semasa)" :key="m.label"
                :data-tour="m.label" :href="m.href" :type="m.buka ? 'button' : undefined"
                class="ikon-menu flex flex-col items-center gap-1.5 rounded-2xl py-1.5 text-[13px] font-semibold"
                v-on="m.buka ? { click: m.buka } : {}"
            >
                <span class="relative">
                    <IkonWarna :ikon="m.ikon" class="block text-[46px]" />
                    <span v-if="m.notis && bilNotis" class="absolute -right-1.5 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-[#D6264B] px-1 text-xs font-bold text-white">{{ bilNotis }}</span>
                </span>
                {{ m.label }}
            </component>
        </nav>

        <template v-if="semasa">
            <KadKelasAkanDatang :key="semasa.daftar_id" :kelas="semasa.kelasAkanDatang" :nama="semasa.nama" :acara="kalendar" />

            <Helaian ref="kehadiran" :tajuk="`Kehadiran ${namaPendek(semasa.nama)}`" :sub="semasa.kelas">
                <SenaraiKehadiran :kehadiran="semasa.kehadiran" />
            </Helaian>
            <Helaian ref="yuran" :tajuk="`Yuran ${namaPendek(semasa.nama)} ${tahun}`" :sub="semasa.kelas">
                <YuranSetahun :status="semasa.statusBulanan" />
                <Link href="/user/bayaran" class="mt-5 grid h-12 place-items-center rounded-full bg-purple-900 font-semibold text-white active:scale-[.98] dark:bg-violet-600">{{ semasa.yuran.baki > 0 ? `Bayar bulan ini, ${rm(semasa.yuran.baki)}` : 'Bayar bulan lain' }}</Link>
            </Helaian>
        </template>

        <Helaian ref="lain" tajuk="Lain-lain">
            <template v-if="anak.length > 1">
                <h3 class="mb-2 font-semibold">Kedudukan anak</h3>
                <SusunAnak :anak="anak" />
            </template>
            <button type="button" class="mt-4 h-12 w-full rounded-full bg-[#F3EFFA] font-semibold active:scale-[.98] dark:bg-white/10" @click="ulangTutorial">Tunjuk cara guna</button>
            <a href="/daftar" class="mt-4 grid h-12 place-items-center rounded-full bg-purple-900 font-semibold text-white active:scale-[.98] dark:bg-violet-600">Daftar anak lain</a>
        </Helaian>
    </div>
</template>

<style scoped>
.ikon-menu { transition: transform .12s ease; }
.ikon-menu:active { transform: scale(.92); }
.ikon-menu:focus-visible { outline: 3px solid #A78BFA; }
</style>
