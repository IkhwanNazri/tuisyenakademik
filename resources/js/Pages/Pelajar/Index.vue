<script setup>
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import HalamanCrud from '../../Components/HalamanCrud.vue'
import PautanWasap from '../../Components/PautanWasap.vue'
import StatusHantar from '../../Components/StatusHantar.vue'
import { useTungguHantar } from '../../composables/useTungguHantar.js'
import { jadiPilihan, rm } from '../../composables/format.js'

// Data datang dari Admin\PelajarController@index
const props = defineProps({
    senarai: Object,
    tapis: Object,
    jumlah: Object,
    senaraiKelas: Array,
    yuran: Object, // { belum, saluran, adaPush, emelUjian, hariIni: [{ daftar_id, nama, saluran, status, ralat }] }
})

// ---------- Peringatan yuran: email + WhatsApp terus dari server ----------
const wasapAuto = computed(() => props.yuran.saluran.includes('wasap'))
const cara = computed(() => ['email', wasapAuto.value && 'WhatsApp', props.yuran.adaPush && 'notification app'].filter(Boolean).join(', '))
const bil = (status) => props.yuran.hariIni.filter((h) => h.status === status).length
const gagal = computed(() => props.yuran.hariIni.filter((h) => h.status === 'gagal'))
const statusHariIni = (baris) => props.yuran.hariIni.filter((h) => h.daftar_id === baris.daftar_id)
useTungguHantar(() => bil('menunggu') > 0, ['yuran'])

const menghantar = ref(false)
const ingatkan = (daftarId = null) => {
    if (!daftarId && !confirm(`Hantar ${cara.value} peringatan yuran kepada ${props.yuran.belum} ibu bapa?`)) return
    router.post('/panel/pelajar/ingatkan', { daftar_id: daftarId }, {
        preserveScroll: true,
        onStart: () => { menghantar.value = true },
        onFinish: () => { menghantar.value = false },
    })
}
// ---------- Berhenti ----------
const tukarStatus = (baris) => {
    const berhenti = !baris.berhenti
    const soalan = berhenti
        ? `${baris.nama} berhenti? Bulan ini bulan terakhir, yuran bulan seterusnya tidak ditagih.`
        : `Aktifkan semula ${baris.nama}? Yuran akan ditagih semula.`
    if (!confirm(soalan)) return
    router.post(`/panel/pelajar/${baris.id}/berhenti`, { berhenti }, { preserveScroll: true })
}

const ringkasan = computed(() => [
    { label: 'Jumlah pelajar', nilai: props.jumlah.semua },
    { label: 'Belum ada kelas', nilai: props.jumlah.tiadaKelas },
])

const lajur = [
    { kunci: 'nama', label: 'Nama' },
    { kunci: 'kelas', label: 'Kelas' },
    { kunci: 'darjah', label: 'Darjah' },
    { kunci: 'baki', label: 'Yuran bulan ini' },
]

// Kad di telefon
const kad = (b) => ({ tajuk: b.nama, sub: b.kelas ?? 'Belum ada kelas' })

const medan = computed(() => [
    { kunci: 'nama', label: 'Nama pelajar', wajib: true },
    { kunci: 'kelas_id', label: 'Kelas', wajib: true, pilihan: jadiPilihan(props.senaraiKelas) },
    { kunci: 'darjah', label: 'Darjah / tingkatan' },
])
</script>

<template>
    <HalamanCrud
        tajuk="Senarai Pelajar" url="/panel/pelajar" petunjuk-cari="Cari nama atau kelas..."
        :senarai="senarai" :tapis="tapis" :ringkasan="ringkasan" :lajur="lajur" :medan="medan" :kad="kad"
    >
        <template v-if="yuran.belum" #atas>
            <section class="rounded-2xl bg-white p-5 ring-1 ring-[#EEEAF6] dark:bg-[#1A1826] dark:ring-white/[.06]">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-semibold">{{ yuran.belum }} pelajar belum habis bayar yuran bulan ini</h3>
                        <p class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">Ibu bapa akan terima {{ cara }}, paling banyak sekali sehari.</p>
                        <p v-if="yuran.emelUjian" class="text-sm font-medium text-amber-700 dark:text-amber-400">Mod ujian: semua email pergi ke {{ yuran.emelUjian }}</p>
                    </div>
                    <button type="button" :disabled="menghantar" class="h-12 w-full rounded-full bg-purple-900 px-6 font-semibold text-white hover:bg-purple-800 active:scale-[.98] disabled:opacity-50 sm:w-auto" @click="ingatkan()">Ingatkan semua</button>
                </div>
                <div v-if="yuran.hariIni.length" class="mt-4 text-sm" role="status">
                    <p>Hari ini: {{ bil('dihantar') }} dihantar<template v-if="bil('menunggu')">, {{ bil('menunggu') }} sedang dihantar</template><template v-if="gagal.length">, {{ gagal.length }} gagal. Tekan "Ingatkan semua" untuk cuba semula.</template></p>
                    <ul v-if="gagal.length" class="mt-2 max-h-40 space-y-1 overflow-y-auto">
                        <li v-for="h in gagal" :key="`${h.daftar_id}-${h.saluran}`"><b class="font-semibold">{{ h.nama }}</b> <StatusHantar :hantaran="[h]" /></li>
                    </ul>
                </div>
            </section>
        </template>
        <template #sel-nama="{ baris }">
            <span class="font-semibold text-purple-800 dark:text-purple-300">{{ baris.nama }}</span>
            <span v-if="baris.berhenti" class="block text-xs font-semibold text-red-600">Berhenti selepas {{ baris.berhenti }}</span>
        </template>
        <template #sel-baki="{ baris }">
            <span v-if="baris.baki === null">-</span>
            <span v-else-if="baris.baki > 0" class="whitespace-nowrap font-medium text-amber-700 dark:text-amber-400">Baki {{ rm(baris.baki) }}</span>
            <span v-else class="font-medium text-green-700 dark:text-green-400">Selesai</span>
            <StatusHantar :hantaran="statusHariIni(baris)" />
        </template>
        <template #lencana="{ baris }">
            <span v-if="baris.berhenti" class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">Berhenti selepas {{ baris.berhenti }}</span>
            <span v-if="baris.baki > 0" class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">Baki {{ rm(baris.baki) }}</span>
            <span v-else-if="baris.baki !== null" class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">Yuran selesai</span>
        </template>
        <template #tindakan="{ baris }">
            <button v-if="baris.baki > 0" type="button" :disabled="menghantar" class="rounded-lg px-2.5 py-2 text-green-700 hover:bg-green-50 disabled:opacity-50 dark:text-green-400 dark:hover:bg-white/5" @click="ingatkan(baris.daftar_id)">Ingatkan</button>
            <button v-if="baris.baki !== null" type="button" class="rounded-lg px-2.5 py-2 text-red-600 hover:bg-red-50 dark:hover:bg-white/5" @click="tukarStatus(baris)">
                {{ baris.berhenti ? 'Aktifkan semula' : 'Berhenti' }}
            </button>
            <PautanWasap v-if="!wasapAuto" :href="baris.wasap" label="WhatsApp" />
            <a :href="`/pelajar/${baris.id}/qr`" target="_blank" class="rounded-lg px-2.5 py-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-white/5">QR</a>
        </template>
    </HalamanCrud>
</template>
