<script setup>
// Home admin di telefon: peringatan, ikon pintasan, angka utama, kemudian kad yang sama dengan desktop
import { Link } from '@inertiajs/vue3'
import { ikonTunggu } from '../../../ikon/biskit.js'
import { warnaBayar, warnaDaftar, warnaHadir, warnaKelas, warnaLagi, warnaMarkah, warnaNotis, warnaPelajar } from '../../../ikon/warna.js'
import Ikon from '../../../Components/Ikon.vue'
import IkonWarna from '../../../Components/IkonWarna.vue'
import KadKapsul from '../Papan/KadKapsul.vue'
import KadRingkasan from '../Papan/KadRingkasan.vue'
import KadSorotan from '../Papan/KadSorotan.vue'
import KadTolok from '../Papan/KadTolok.vue'
import KalenderMini from '../Papan/KalenderMini.vue'
import PanelSenarai from '../Papan/PanelSenarai.vue'
import { nombor } from '../Papan/utiliti'
import '../Papan/papan-pemuka.css'

defineProps({
    papan: { type: Object, required: true },
    tolok: { type: Object, required: true },
})

const bukaMenu = () => window.dispatchEvent(new Event('buka-menu'))

const IKON = [
    { label: 'Pendaftaran', ikon: warnaDaftar, href: '/panel/pendaftaran' },
    { label: 'Pelajar', ikon: warnaPelajar, href: '/panel/pelajar' },
    { label: 'Kelas', ikon: warnaKelas, href: '/panel/kelas' },
    { label: 'Kehadiran', ikon: warnaHadir, href: '/panel/kehadiran' },
    { label: 'Transaksi', ikon: warnaBayar, href: '/panel/transaksi' },
    { label: 'Markah', ikon: warnaMarkah, href: '/panel/markah' },
    { label: 'Peringatan', ikon: warnaNotis, href: '/panel/peringatan' },
    { label: 'Lain-lain', ikon: warnaLagi, buka: bukaMenu },
]
</script>

<template>
    <div class="papan-pemuka space-y-3.5 text-[#2A2440] dark:text-[#EEEBFA]">
        <Link v-if="papan.peringatan" :href="papan.peringatan.href" class="peringatan kad-kilat flex min-h-14 items-center gap-3 px-3 py-2 text-white">
            <span class="grid size-[38px] shrink-0 place-items-center rounded-xl bg-white text-[24px] text-[#C4183C]"><Ikon :ikon="ikonTunggu" /></span>
            <span class="min-w-0 flex-1 text-[13px] leading-snug"><span class="block text-[15px] font-bold">{{ papan.peringatan.tajuk }}</span>{{ papan.peringatan.teks }}</span>
            <span class="butang-gel px-5 py-2 text-sm font-bold">Semak</span>
        </Link>

        <nav aria-label="Menu utama" class="grid grid-cols-4 gap-y-1.5">
            <component
                :is="m.href ? Link : 'button'" v-for="m in IKON" :key="m.label" :href="m.href" :type="m.href ? undefined : 'button'"
                class="ikon-menu flex flex-col items-center gap-1.5 rounded-2xl py-1.5 text-[13px] font-semibold"
                v-on="m.buka ? { click: m.buka } : {}"
            >
                <IkonWarna :ikon="m.ikon" class="block text-[46px]" />
                {{ m.label }}
            </component>
        </nav>

        <div class="grid grid-cols-2 gap-3">
            <Link v-for="k in papan.statistik" :key="k.kunci" :href="k.href" class="ikon-menu kad-kilat block p-4">
                <span class="block text-[13px] font-medium text-[#5F5A75] dark:text-[#B4AFCA]">{{ k.tajuk }}</span>
                <span class="mt-1 block text-[26px] font-bold leading-tight tracking-tight tabular-nums">{{ k.unit === 'ringgit' ? 'RM ' : '' }}{{ nombor(k.nilai) }}</span>
                <span v-if="k.nota" class="block text-[13px] leading-snug text-[#5F5A75] dark:text-[#B4AFCA]">{{ k.nota.arah === 'naik' ? '+' : k.nota.arah === 'turun' ? '-' : '' }}{{ k.nota.nilai }} {{ k.nota.teks }}</span>
            </Link>
        </div>

        <KadRingkasan :yuran="papan.yuran" />
        <KadTolok :tolok="tolok" />
        <div class="kad-kilat p-5"><PanelSenarai :senarai="papan.tertunggak" /></div>
        <KadSorotan :senarai="papan.transaksi" />
        <KadKapsul :kalender="papan.kalendar" />
        <section aria-label="Kalendar kelas" class="kad-kilat p-5"><KalenderMini :acara="papan.kalendar" /></section>
    </div>
</template>

<style scoped>
.ikon-menu { transition: transform .12s ease; }
.ikon-menu:active { transform: scale(.94); }
.ikon-menu:focus-visible, .peringatan:focus-visible { outline: 3px solid #A78BFA; outline-offset: 2px; }
.peringatan, .dark .peringatan {
    background: linear-gradient(180deg, #E5304F, #B8123A);
    box-shadow: inset 0 2px 1px rgba(255, 255, 255, .45), inset 0 -3px 6px rgba(90, 0, 25, .35), 0 14px 24px -16px rgba(184, 18, 58, .9);
}
.peringatan:active { transform: scale(.98); }
</style>
