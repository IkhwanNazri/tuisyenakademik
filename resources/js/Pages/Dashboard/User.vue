<script setup>
import { Head } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'
import StatCard from '../../Components/StatCard.vue'

// Data datang dari DashboardController@user
defineProps({
    pelajar: Object,
    jumlahBayaran: Number,
    statusBulanan: Object,
    acara: Array,
})

const rm = (nilai) => `RM ${Number(nilai).toFixed(2)}`
const tarikh = (nilai) => new Date(nilai).toLocaleDateString('ms-MY', { day: 'numeric', month: 'short', year: 'numeric' })
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout title="Dashboard">
        <!-- Belum ada rekod pelajar -->
        <p v-if="!pelajar" class="rounded-2xl bg-amber-50 p-4 text-sm text-amber-800">
            Tiada rekod pelajar lagi. Rekod akan muncul selepas pembayaran pendaftaran berjaya.
        </p>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <StatCard label="Pelajar" :value="pelajar?.nama ?? '-'" :note="pelajar?.kelas" />
            <StatCard label="Jumlah dibayar" :value="rm(jumlahBayaran)" />
        </div>

        <!-- Status yuran bulanan -->
        <section class="kad-kaca p-5">
            <h2 class="mb-3 font-semibold">Yuran bulanan</h2>
            <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 lg:grid-cols-6">
                <div
                    v-for="(jumlah, bulan) in statusBulanan"
                    :key="bulan"
                    class="rounded-2xl p-3 text-center text-xs font-semibold"
                    :class="jumlah > 0 ? 'bg-green-100 text-green-700' : 'bg-[#F3EFFA] text-[#8C86A3] dark:bg-white/5 dark:text-[#8F8AA8]'"
                >
                    <p>{{ bulan }}</p>
                    <p class="mt-1">{{ jumlah > 0 ? 'Dibayar' : 'Belum' }}</p>
                </div>
            </div>
        </section>

        <!-- Acara akan datang -->
        <section class="kad-kaca p-5">
            <h2 class="mb-3 font-semibold">Acara</h2>
            <p v-if="!acara.length" class="text-sm text-[#8C86A3] dark:text-[#8F8AA8]">Tiada acara.</p>
            <ul v-else class="space-y-2">
                <li v-for="a in acara" :key="a.title + a.start" class="flex items-center gap-3 text-sm">
                    <span class="h-3 w-3 rounded-full" :style="{ background: a.color || '#7C3AED' }"></span>
                    <span class="font-medium">{{ a.title }}</span>
                    <span class="ml-auto text-[#8C86A3] dark:text-[#8F8AA8]">{{ tarikh(a.start) }}</span>
                </li>
            </ul>
        </section>
    </AppLayout>
</template>
