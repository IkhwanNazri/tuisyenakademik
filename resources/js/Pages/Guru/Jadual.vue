<script setup>
// Jadual kelas yang diajar guru. Data: GuruController@jadual
import { computed } from 'vue'
import { Head } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'
import JadualTelefon from '../Jadual/JadualTelefon.vue'
import KalenderMini from '../Dashboard/Papan/KalenderMini.vue'
import SenaraiKelas from './SenaraiKelas.vue'
import { useIsMobile } from '../../composables/useIsMobile.js'

const props = defineProps({
    kelas: { type: Array, required: true }, // [{ nama, hari, masa, bil_pelajar }]
    kalendar: { type: Array, required: true },
})

const telefon = useIsMobile()

// JadualTelefon asalnya untuk anak: satu baris satu kelas, tanpa nama anak
const baris = computed(() => props.kelas.map((k, i) => ({ daftar_id: i + 1, kelas: k.nama, bil_pelajar: k.bil_pelajar })))
</script>

<template>
    <Head title="Jadual" />

    <AppLayout title="Jadual" :penuh="telefon">
        <JadualTelefon v-if="telefon" :anak="baris" :kalendar="kalendar" kosong="Belum ada kelas. Admin akan pilih kelas anda." />
        <div v-else class="mx-auto grid max-w-5xl items-start gap-5 text-[#2A2440] dark:text-[#EEEBFA] lg:grid-cols-2">
            <section class="kad-kaca p-5 sm:p-6" aria-label="Kalendar kelas"><KalenderMini :acara="kalendar" /></section>
            <section class="kad-kaca p-5 sm:p-6">
                <h2 class="mb-3 text-lg font-semibold">Kelas saya</h2>
                <SenaraiKelas :kelas="kelas" />
            </section>
        </div>
    </AppLayout>
</template>
