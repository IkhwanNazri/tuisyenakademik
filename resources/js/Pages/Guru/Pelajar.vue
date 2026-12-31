<script setup>
// Pelajar dalam kelas guru, dengan kehadiran. Data: GuruController@pelajar
import { computed, ref } from 'vue'
import { Head } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'

const props = defineProps({
    kelas: { type: Array, required: true }, // nama kelas
    pelajar: { type: Array, required: true }, // [{ id, nama, kelas, hadirBulanIni, hadirHariIni }]
})

const cari = ref('')
const kumpulan = computed(() => {
    const teks = cari.value.trim().toLowerCase()
    return props.kelas.map((nama) => ({
        nama,
        pelajar: props.pelajar.filter((p) => p.kelas === nama && p.nama.toLowerCase().includes(teks)),
    }))
})
const bulan = new Date().toLocaleDateString('ms-MY', { month: 'long' })
</script>

<template>
    <Head title="Pelajar" />

    <AppLayout title="Pelajar">
        <div class="mx-auto max-w-5xl space-y-5 text-[#2A2440] dark:text-[#EEEBFA]">
            <input v-if="pelajar.length" v-model="cari" type="search" placeholder="Cari nama pelajar" aria-label="Cari nama pelajar" class="h-12 w-full rounded-full border-0 bg-white/90 px-5 text-base focus:ring-2 focus:ring-violet-500 dark:bg-[#1A1826]">

            <div class="grid items-start gap-5 lg:grid-cols-2">
                <section v-for="k in kumpulan" :key="k.nama" class="kad-kaca p-5 sm:p-6">
                    <h2 class="text-lg font-semibold">{{ k.nama }}</h2>
                    <ul v-if="k.pelajar.length" class="mt-2 divide-y divide-[#EEEAF6] dark:divide-white/10">
                        <li v-for="p in k.pelajar" :key="p.id" class="flex items-center gap-3 py-3">
                            <div class="min-w-0 flex-1">
                                <p class="break-words font-medium">{{ p.nama }}</p>
                                <p class="text-sm text-[#5F5A75] dark:text-[#B4AFCA]">Hadir {{ p.hadirBulanIni }} kali bulan {{ bulan }}</p>
                            </div>
                            <p v-if="p.hadirHariIni" class="shrink-0 text-sm font-semibold text-emerald-700 dark:text-emerald-300">Hadir {{ p.hadirHariIni }}</p>
                        </li>
                    </ul>
                    <p v-else class="mt-2 text-sm">{{ cari ? 'Tiada nama yang sepadan.' : 'Belum ada pelajar.' }}</p>
                </section>
            </div>
            <p v-if="!kelas.length" class="kad-kaca p-6 text-center">Belum ada kelas. Admin akan pilih kelas anda.</p>
        </div>
    </AppLayout>
</template>
