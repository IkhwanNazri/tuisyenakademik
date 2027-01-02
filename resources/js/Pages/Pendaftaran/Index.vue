<script setup>
import { computed } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import HalamanCrud from '../../Components/HalamanCrud.vue'
import SalinInfoKelas from './SalinInfoKelas.vue'
import LencanaStatus from '../../Components/LencanaStatus.vue'
import LencanaJenis from '../../Components/LencanaJenis.vue'
import { rm } from '../../composables/format.js'

// Data datang dari Admin\PendaftaranController@index
const props = defineProps({
    senarai: Object,
    tapis: Object,
    jumlah: Object,
    senaraiKelas: Array,
    senaraiTahap: Array, // Tahun/Tingkatan bagi kelas gabungan
    infoKelas: Array, // [{ nama, teks }]
    ujian: Object, // { jumlah, pautan }, null = dimatikan
})

// Link WhatsApp selepas akaun ibu bapa dibuka
const pautanAkaun = computed(() => usePage().props.flash?.pautanAkaun)

const bukaAkaun = (baris, perluBayar = false) => {
    // Pilihan ini tidak boleh ditukar selepas akaun dibuka, jadi sahkan dahulu
    if (!baris.adaAkaun) {
        const soalan = perluBayar
            ? `Buka akaun ${baris.student_name}? Baki ${rm(baris.harga_kelas)} akan keluar untuk dibayar.`
            : `Buka akaun ${baris.student_name} sebagai sudah settle? Tiada bayaran pendaftaran akan dituntut.`
        if (!confirm(soalan)) return
    }

    router.post(`/panel/pendaftaran/${baris.id}/akaun`, { perlu_bayar: perluBayar }, { preserveScroll: true })
}

const belumBayar = computed(() => props.jumlah.semua - props.jumlah.paid)

const ringkasan = computed(() => [
    { label: 'Jumlah pendaftaran', nilai: props.jumlah.semua },
    { label: 'Sudah bayar', nilai: props.jumlah.paid },
    { label: 'Belum bayar', nilai: belumBayar.value },
])

const tab = computed(() => [
    { kunci: 'semua', label: 'Semua', bil: props.jumlah.semua },
    { kunci: 'paid', label: 'Sudah bayar', bil: props.jumlah.paid },
    { kunci: 'belum', label: 'Belum bayar', bil: belumBayar.value },
    { kunci: 'lama', label: 'Pelajar lama', bil: props.jumlah.lama },
    { kunci: 'baru', label: 'Pelajar baru', bil: props.jumlah.baru },
])

const lajur = [
    { kunci: 'student_name', label: 'Pelajar' },
    { kunci: 'guardian_first_name', label: 'Penjaga' },
    { kunci: 'kelas', label: 'Kelas' },
    { kunci: 'status', label: 'Status' },
]

// Kad di telefon
const kad = (b) => ({ tajuk: b.student_name, sub: b.kelas, kanan: rm(b.harga_kelas), butir: [['MyKid', b.mykid], ['Telefon', b.guardian_mobile]] })

const medan = computed(() => [
    { kunci: 'student_name', label: 'Nama pelajar', wajib: true },
    { kunci: 'mykid', label: 'MyKid / IC anak (jika ada)', separuh: true },
    {
        kunci: 'gender', label: 'Jantina', wajib: true, separuh: true,
        pilihan: [{ nilai: 'Lelaki', label: 'Lelaki' }, { nilai: 'Perempuan', label: 'Perempuan' }],
    },
    {
        kunci: 'kelas', label: 'Kelas', wajib: true, separuh: true,
        pilihan: props.senaraiKelas.map((k) => ({ nilai: k, label: k })),
    },
    {
        kunci: 'tingkatan', label: 'Tahun / Tingkatan (kelas gabungan)', separuh: true,
        pilihan: props.senaraiTahap.map((t) => ({ nilai: t, label: t })),
    },
    { kunci: 'harga_kelas', label: 'Harga kelas (RM)', jenis: 'number', wajib: true, separuh: true },
    { kunci: 'subjek', label: 'Subjek dipilih hanya (Tingkatan 4 & 5)' },
    { kunci: 'alamat', label: 'Alamat', wajib: true },
    { kunci: 'guardian_first_name', label: 'Nama penjaga', wajib: true },
    { kunci: 'guardian_ic', label: 'No. IC penjaga (untuk login)', separuh: true },
    { kunci: 'guardian_email', label: 'Emel penjaga', jenis: 'email', wajib: true },
    { kunci: 'guardian_mobile', label: 'No. telefon', wajib: true, separuh: true },
    {
        kunci: 'status', label: 'Status', wajib: true, separuh: true, asal: 'pending',
        pilihan: [{ nilai: 'pending', label: 'Belum bayar' }, { nilai: 'paid', label: 'Sudah bayar' }],
    },
    {
        kunci: 'bayar_jumlah', label: 'Dah bayar di kaunter (RM)', jenis: 'number', tambahSahaja: true,
        bantuan: 'Kosongkan jika belum bayar apa-apa.',
    },
    {
        kunci: 'bayar_untuk', label: 'Bayaran untuk', jenis: 'pil', tambahSahaja: true, asal: 'registration',
        pilihan: [{ nilai: 'registration', label: 'Daftar' }, { nilai: 'monthly', label: 'Yuran' }, { nilai: 'module', label: 'Modul' }, { nilai: 'semua', label: 'Bayar semua' }],
        bantuan: 'Bayar semua = harga penuh, jumlah tak perlu ditaip. Bayar separuh pendaftaran: pilih Daftar. Yuran = bulan ini.',
    },
])
</script>

<template>
    <HalamanCrud
        tajuk="Pendaftaran" url="/panel/pendaftaran" petunjuk-cari="Cari pelajar, penjaga, emel atau No. IC..."
        :senarai="senarai" :tapis="tapis" :ringkasan="ringkasan" :tab="tab" :lajur="lajur" :medan="medan" :kad="kad"
    >
        <template #atas>
            <SalinInfoKelas :senarai="infoKelas" />
            <div v-if="ujian" class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-4 dark:bg-[#1A1826]">
                <div class="min-w-0">
                    <p class="text-sm font-semibold">Ujian bayaran RM{{ ujian.jumlah }}</p>
                    <p class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">Kad Kelas Ujian keluar pada orang yang buka link ini sahaja. Bayaran sebenar.</p>
                </div>
                <a :href="ujian.pautan" target="_blank" rel="noopener" class="grid min-h-11 place-items-center rounded-full bg-green-700 px-5 text-sm font-semibold text-white hover:bg-green-800">
                    Hantar link ujian
                </a>
            </div>
        </template>
        <template #sel-student_name="{ baris }">
            <p class="font-semibold text-purple-800 dark:text-purple-300">{{ baris.student_name }}</p>
            <p class="text-xs text-gray-500">{{ baris.mykid }}</p>
        </template>
        <template #sel-guardian_first_name="{ baris }">
            <p>{{ baris.guardian_first_name }}</p>
            <p class="text-xs text-gray-500">{{ baris.guardian_email }}</p>
        </template>
        <template #sel-kelas="{ baris }">
            <p>{{ baris.kelas }}</p>
            <p class="text-xs text-gray-500">{{ rm(baris.harga_kelas) }}</p>
            <LencanaJenis :jenis="baris.jenis" />
            <p v-if="baris.subjek || baris.tingkatan" class="text-xs text-gray-500">{{ [baris.tingkatan, baris.subjek].filter(Boolean).join(': ') }}</p>
        </template>
        <template #sel-status="{ baris }"><LencanaStatus :status="baris.status" /></template>
        <template #lencana="{ baris }"><LencanaStatus :status="baris.status" /><LencanaJenis :jenis="baris.jenis" /></template>
        <template #tindakan="{ baris }">
            <button v-if="!baris.adaAkaun" type="button" class="rounded-lg px-2.5 py-2 text-green-700 hover:bg-green-50 dark:text-green-400 dark:hover:bg-white/5" @click="bukaAkaun(baris, true)">
                Buka akaun: perlu bayar
            </button>
            <button type="button" class="rounded-lg px-2.5 py-2 text-green-700 hover:bg-green-50 dark:text-green-400 dark:hover:bg-white/5" @click="bukaAkaun(baris)">
                {{ baris.adaAkaun ? 'Link password' : 'Buka akaun: dah settle' }}
            </button>
        </template>
    </HalamanCrud>

    <!-- Muncul selepas "Buka akaun" -->
    <a
        v-if="pautanAkaun" :href="pautanAkaun" target="_blank" rel="noopener"
        class="pautan-akaun fixed bottom-[calc(max(env(safe-area-inset-bottom),14px)+162px)] left-1/2 z-50 -translate-x-1/2 whitespace-nowrap rounded-full bg-green-700 px-6 py-3.5 text-sm font-semibold text-white shadow-lg md:bottom-8"
    >
        Hantar link di WhatsApp
    </a>
</template>

<style>
/* Borang telefon sedang dibuka: jangan tutup medan */
body:has(.bar-simpan) .pautan-akaun { display: none; }
</style>
