<script setup>
// Jadual kelas anak (ibu bapa). Data: DashboardController@jadual
import { Head } from '@inertiajs/vue3'
import { faChalkboardUser } from '@fortawesome/free-solid-svg-icons'
import AppLayout from '../../Layouts/AppLayout.vue'
import IkonHias from '../../Components/IkonHias.vue'
import KalenderMini from '../Dashboard/Papan/KalenderMini.vue'

defineProps({
    anak: { type: Array, required: true }, // [{ daftar_id, nama, kelas, hari, masa }]
    kalendar: { type: Array, required: true },
})
</script>

<template>
    <Head title="Jadual" />

    <AppLayout title="Jadual">
        <div class="mx-auto grid max-w-5xl items-start gap-5 text-[#2A2440] dark:text-[#EEEBFA] lg:grid-cols-2">
            <section class="kad-kaca p-5 sm:p-6" aria-label="Kalendar kelas"><KalenderMini :acara="kalendar" /></section>

            <ul class="space-y-3">
                <li v-for="a in anak" :key="a.daftar_id" class="kad-kaca flex items-center gap-4 p-5">
                    <IkonHias :ikon="faChalkboardUser" tema="hijau" :saiz="48" />
                    <div class="min-w-0">
                        <p class="break-words font-semibold">{{ a.nama }}</p>
                        <p class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">{{ a.kelas }}</p>
                        <p class="mt-1 font-medium">{{ a.hari ? `${a.hari}, ${a.masa}` : 'Tanya admin untuk jadual kelas ini' }}</p>
                    </div>
                </li>
                <li v-if="!anak.length" class="kad-kaca p-6 text-center text-sm">Jadual muncul selepas pendaftaran selesai.</li>
            </ul>
        </div>
    </AppLayout>
</template>
