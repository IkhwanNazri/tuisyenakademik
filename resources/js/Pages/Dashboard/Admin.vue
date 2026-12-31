<script setup>
import { Head } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'
import StatCard from '../../Components/StatCard.vue'

// Data datang dari DashboardController@admin
defineProps({
    statistik: Object,
    transaksiTerkini: Array,
})

const rm = (nilai) => `RM ${Number(nilai).toFixed(2)}`
const tarikh = (nilai) => new Date(nilai).toLocaleDateString('ms-MY', { day: 'numeric', month: 'short' })

const warnaStatus = (status) => ({
    success: 'bg-green-100 text-green-700',
    failed: 'bg-red-100 text-red-700',
}[status] ?? 'bg-amber-100 text-amber-700')
</script>

<template>
    <Head title="Dashboard Admin" />

    <AppLayout title="Dashboard">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <StatCard label="Pelajar" :value="statistik.pelajar" />
            <StatCard label="Kelas" :value="statistik.kelas" />
            <StatCard label="Ibu bapa" :value="statistik.pengguna" />
            <StatCard label="Jumlah kutipan" :value="rm(statistik.jumlahBayaran)"
                :note="`${statistik.menungguBayaran} pendaftaran belum bayar`" />
        </div>

        <section class="kad-kaca p-5">
            <h2 class="mb-3 font-semibold">Transaksi terkini</h2>
            <p v-if="!transaksiTerkini.length" class="text-sm text-[#8C86A3] dark:text-[#8F8AA8]">Tiada transaksi.</p>
            <ul v-else class="divide-y divide-[#EDE7FB]">
                <li v-for="t in transaksiTerkini" :key="t.id" class="flex items-center gap-3 py-2.5 text-sm">
                    <span class="font-medium capitalize">{{ t.type }}<template v-if="t.bulan"> · {{ t.bulan }}</template></span>
                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold" :class="warnaStatus(t.status)">
                        {{ t.status }}
                    </span>
                    <span class="ml-auto font-semibold">{{ rm(t.jumlah) }}</span>
                    <span class="w-14 text-right text-xs text-[#8C86A3] dark:text-[#8F8AA8]">{{ tarikh(t.created_at) }}</span>
                </li>
            </ul>
        </section>
    </AppLayout>
</template>
