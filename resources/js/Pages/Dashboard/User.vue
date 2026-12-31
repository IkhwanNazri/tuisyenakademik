<script setup>
import { Head } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'
import StatCard from '../../Components/StatCard.vue'
import PopupYuran from '../../Components/PopupYuran.vue'

// Data datang dari DashboardController@user
defineProps({
    anak: Array,
    tahun: Number,
    jumlahBayaran: Number,
    yuranTertunggak: Array,
    kunciPopup: String,
    acara: Array,
})

const STATUS = {
    dibayar: { label: 'Dibayar', kelas: 'bg-green-100 text-green-700' },
    separa: { label: 'Separuh', kelas: 'bg-amber-100 text-amber-800' },
    belum: { label: 'Belum', kelas: 'bg-[#F3EFFA] text-[#6B6680] dark:bg-white/5 dark:text-[#A9A4C0]' },
    tiada: { label: '-', kelas: 'bg-[#F3EFFA] text-[#8C86A3] opacity-60 dark:bg-white/5 dark:text-[#8F8AA8]' },
}

const rm = (nilai) => `RM ${Number(nilai).toFixed(2)}`
const tarikh = (nilai) => new Date(nilai).toLocaleDateString('ms-MY', { day: 'numeric', month: 'short', year: 'numeric' })
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout title="Dashboard">
        <!-- Belum ada rekod pelajar -->
        <p v-if="!anak.length" class="rounded-2xl bg-amber-50 p-4 text-sm text-amber-800">
            Tiada rekod pelajar lagi. Rekod akan muncul selepas pembayaran pendaftaran berjaya.
        </p>

        <PopupYuran v-if="yuranTertunggak.length" :senarai="yuranTertunggak" :kunci="kunciPopup" />

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <StatCard v-for="a in anak" :key="a.daftar_id" label="Pelajar" :value="a.nama" :note="a.kelas" />
            <StatCard label="Jumlah dibayar" :value="rm(jumlahBayaran)" />
        </div>

        <!-- Status yuran bulanan, satu bahagian bagi setiap anak -->
        <section v-for="a in anak" :key="a.daftar_id" class="kad-kaca p-5">
            <h2 class="font-semibold">Yuran bulanan {{ tahun }}</h2>
            <p class="mb-3 text-sm text-[#6B6680] dark:text-[#A9A4C0]">{{ a.nama }}</p>
            <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 lg:grid-cols-6">
                <div
                    v-for="(status, bulan) in a.statusBulanan"
                    :key="bulan"
                    class="rounded-2xl p-3 text-center text-xs font-semibold"
                    :class="STATUS[status].kelas"
                >
                    <p>{{ bulan }}</p>
                    <p class="mt-1">{{ STATUS[status].label }}</p>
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
