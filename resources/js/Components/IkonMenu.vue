<script setup>
// Ikon menu. Tambah ikon baru dengan menambah satu baris dalam IKON.
// hias = jubin 3D berkilat (sidebar), tanpa hias = ikon rata (nav telefon)
import {
    ikonKeluar, ikonLoceng, ikonPembesar, ikonKalendar, ikonCarta, ikonProfil, ikonKelas, ikonSenaraiSemak, ikonSejarah, ikonKadBank,
    ikonKertas, ikonRumah, ikonKad, ikonQr, ikonPetak, ikonPelajar, ikonTambahOrang, ikonGuru, ikonSetting,
} from '../ikon/biskit.js'
import Ikon from './Ikon.vue'
import IkonHias from './IkonHias.vue'

defineProps({
    nama: { type: String, required: true },
    hias: { type: Boolean, default: false },
    saiz: { type: Number, default: 30 }, // px, untuk hias sahaja
})

const IKON = {
    home: { ikon: ikonRumah, tema: 'ungu' },
    urus: { ikon: ikonPetak, tema: 'ungu' },
    daftar: { ikon: ikonTambahOrang, tema: 'jambu' },
    pelajar: { ikon: ikonPelajar, tema: 'biru' },
    kelas: { ikon: ikonKelas, tema: 'hijau' },
    kad: { ikon: ikonKad, tema: 'jambu' },
    markah: { ikon: ikonCarta, tema: 'ungu' },
    peringatan: { ikon: ikonLoceng, tema: 'kuning' },
    banner: { ikon: ikonPembesar, tema: 'merah' },
    qr: { ikon: ikonQr, tema: 'gelap' },
    sejarah: { ikon: ikonSejarah, tema: 'kuning' },
    hadir: { ikon: ikonSenaraiSemak, tema: 'kuning' },
    bayar: { ikon: ikonKadBank, tema: 'hijau' },
    jadual: { ikon: ikonKalendar, tema: 'jambu' },
    profil: { ikon: ikonProfil, tema: 'gelap' },
    exam: { ikon: ikonKertas, tema: 'biru' },
    guru: { ikon: ikonGuru, tema: 'biru' },
    setting: { ikon: ikonSetting, tema: 'ungu' },
    keluar: { ikon: ikonKeluar, tema: 'merah' },
}
</script>

<template>
    <IkonHias v-if="hias" v-bind="IKON[nama] ?? IKON.home" :saiz="saiz" />
    <Ikon v-else :ikon="(IKON[nama] ?? IKON.home).ikon" class="!size-full" aria-hidden="true" />
</template>
