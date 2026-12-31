<script setup>
/**
 * Dashboard guru. Reka bentuk sementara sama seperti ibu bapa.
 * Data: GuruController@dashboard -> App\Services\PapanGuru
 */
import { Head } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'
import HeroGuru from './Guru/HeroGuru.vue'
import PaparDesktop from './Guru/PaparDesktop.vue'
import PaparTelefon from './Guru/PaparTelefon.vue'
import { useIsMobile } from '../../composables/useIsMobile.js'

defineProps({
    papan: { type: Object, required: true }, // { kelas, kelasAkanDatang, kalendar, jumlahPelajar, hadirHariIni, banner }
})

const telefon = useIsMobile()
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout title="Dashboard" :penuh="telefon">
        <template v-if="telefon">
            <HeroGuru :papan="papan" />
            <PaparTelefon :papan="papan" class="lembaran relative z-10 -mt-6 min-h-full px-4 pb-32 pt-4" />
        </template>
        <PaparDesktop v-else :papan="papan" />
    </AppLayout>
</template>

<style scoped>
/* Lembaran putih naik menutup hero */
.lembaran { border-radius: 30px 30px 0 0; background: #F8F5FD; }
.dark .lembaran { background: #0F0E17; }
</style>
