<script setup>
// Ikon menu. Tambah ikon baru dengan menambah satu baris dalam IKON.
// hias = jubin 3D berkilat (sidebar), tanpa hias = ikon rata (nav telefon)
import {
    faArrowRightFromBracket, faBell, faBullhorn, faCalendarDays, faChartSimple, faCircleUser, faChalkboardUser, faClipboardCheck, faClockRotateLeft, faCreditCard,
    faFilePen, faHouse, faIdCard, faQrcode, faTableCellsLarge, faUserGraduate, faUserPlus,
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import IkonHias from './IkonHias.vue'

defineProps({
    nama: { type: String, required: true },
    hias: { type: Boolean, default: false },
    saiz: { type: Number, default: 30 }, // px, untuk hias sahaja
})

const IKON = {
    home: { ikon: faHouse, tema: 'ungu' },
    urus: { ikon: faTableCellsLarge, tema: 'ungu' },
    daftar: { ikon: faUserPlus, tema: 'jambu' },
    pelajar: { ikon: faUserGraduate, tema: 'biru' },
    kelas: { ikon: faChalkboardUser, tema: 'hijau' },
    kad: { ikon: faIdCard, tema: 'jambu' },
    markah: { ikon: faChartSimple, tema: 'ungu' },
    peringatan: { ikon: faBell, tema: 'kuning' },
    banner: { ikon: faBullhorn, tema: 'merah' },
    qr: { ikon: faQrcode, tema: 'gelap' },
    sejarah: { ikon: faClockRotateLeft, tema: 'kuning' },
    hadir: { ikon: faClipboardCheck, tema: 'kuning' },
    bayar: { ikon: faCreditCard, tema: 'hijau' },
    jadual: { ikon: faCalendarDays, tema: 'jambu' },
    profil: { ikon: faCircleUser, tema: 'gelap' },
    exam: { ikon: faFilePen, tema: 'biru' },
    keluar: { ikon: faArrowRightFromBracket, tema: 'merah' },
}
</script>

<template>
    <IkonHias v-if="hias" v-bind="IKON[nama] ?? IKON.home" :saiz="saiz" />
    <FontAwesomeIcon v-else :icon="(IKON[nama] ?? IKON.home).ikon" class="!size-full" aria-hidden="true" />
</template>
