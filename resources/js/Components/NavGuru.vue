<script setup>
// Nav bawah guru (telefon sahaja). QR membuka kamera untuk rekod kehadiran.
import { ikonKalendar, ikonPelajar, ikonProfil, ikonQr, ikonRumah } from '../ikon/biskit.js'
import NavBawah from './NavBawah.vue'

const PAUTAN = [
    { label: 'Home', href: '/guru', ikon: ikonRumah },
    { label: 'Jadual', href: '/guru/jadual', ikon: ikonKalendar },
    { label: 'Imbas', href: '/guru/imbas-qr', ikon: ikonQr, tengah: true },
    { label: 'Pelajar', href: '/guru/pelajar', ikon: ikonPelajar },
    { label: 'Profil', href: '/profile', ikon: ikonProfil },
]
</script>

<template>
    <NavBawah :pautan="PAUTAN" />
</template>
