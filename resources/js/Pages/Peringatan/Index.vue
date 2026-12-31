<script setup>
/**
 * Peringatan kelas. Satu klik "Hantar" buat dua perkara:
 *  1. alert keluar di dashboard ibu bapa (POST .../hantar)
 *  2. WhatsApp terbuka dengan mesej siap, admin pilih group kelas dan hantar
 */
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import HalamanCrud from '../../Components/HalamanCrud.vue'
import PautanWasap from '../../Components/PautanWasap.vue'

const props = defineProps({ senarai: Object, tapis: Object, jumlah: Object, senaraiKelas: Array })

const ringkasan = computed(() => [
    { label: 'Jumlah peringatan', nilai: props.jumlah.semua },
    { label: 'Akan datang', nilai: props.jumlah.akanDatang },
])
const lajur = [
    { kunci: 'kelas', label: 'Kelas' },
    { kunci: 'tarikh', label: 'Tarikh' },
    { kunci: 'dihantar', label: 'Dihantar' },
]
const medan = computed(() => [
    { kunci: 'kelas', label: 'Kelas', wajib: true, pilihan: props.senaraiKelas.map((k) => ({ nilai: k.nama, label: `${k.nama} (${k.masa})` })) },
    { kunci: 'topik', label: 'Topik (contoh: Bab 5: Sistem pernafasan)', wajib: true },
    { kunci: 'tarikh', label: 'Tarikh', jenis: 'date', wajib: true, separuh: true },
    { kunci: 'masa', label: 'Masa (contoh: 8.00pm - 10.00pm)', wajib: true, separuh: true },
    { kunci: 'nota', label: 'Nota (contoh: Bawa buku latihan)' },
])

const hantar = (baris) => router.post(`/panel/peringatan/${baris.id}/hantar`, {}, { preserveScroll: true })

// Hantar seorang demi seorang
const helaian = ref(null)
const dipilih = ref(null)
const bukaPenerima = (baris) => {
    dipilih.value = baris
    helaian.value.showModal()
}
const tekanLuar = (e) => {
    if (e.target === helaian.value) helaian.value.close()
}
</script>

<template>
    <HalamanCrud tajuk="Peringatan kelas" url="/panel/peringatan" petunjuk-cari="Cari kelas atau topik..." :senarai="senarai" :tapis="tapis" :ringkasan="ringkasan" :lajur="lajur" :medan="medan">
        <template #sel-kelas="{ baris }"><p class="font-semibold text-purple-800 dark:text-purple-300">{{ baris.kelas }}</p><p class="text-xs text-gray-500">{{ baris.topik }}</p></template>
        <template #sel-tarikh="{ baris }"><p>{{ baris.tarikh }}</p><p class="text-xs text-gray-500">{{ baris.masa }}</p></template>
        <template #sel-dihantar="{ baris }">{{ baris.dihantar ?? 'Belum' }}</template>
        <template #tindakan="{ baris }">
            <PautanWasap :href="baris.wasapGroup" label="Hantar" @click="hantar(baris)" />
            <button type="button" class="rounded-lg px-2.5 py-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-white/5" @click="bukaPenerima(baris)">Seorang ({{ baris.penerima.length }})</button>
        </template>
    </HalamanCrud>

    <dialog ref="helaian" class="helaian-qr" aria-labelledby="tajuk-penerima" @click="tekanLuar">
        <div v-if="dipilih" class="p-6">
            <h2 id="tajuk-penerima" class="text-xl font-semibold">Ibu bapa {{ dipilih.kelas }}</h2>
            <p v-if="!dipilih.penerima.length" class="py-6">Belum ada pelajar dalam kelas ini.</p>
            <ul v-else class="mt-3 max-h-[50vh] divide-y divide-[#EEEAF6] overflow-y-auto dark:divide-white/10">
                <li v-for="p in dipilih.penerima" :key="p.id" class="flex items-center justify-between gap-3 py-2">
                    <span class="min-w-0"><span class="block break-words font-medium">{{ p.penjaga }}</span><span class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">{{ p.pelajar }}</span></span>
                    <PautanWasap :href="p.wasap" label="WhatsApp" class="font-semibold" />
                </li>
            </ul>
            <button type="button" class="mt-4 h-12 w-full rounded-full bg-[#F3EFFA] font-semibold dark:bg-white/10" @click="helaian.close()">Tutup</button>
        </div>
    </dialog>
</template>
