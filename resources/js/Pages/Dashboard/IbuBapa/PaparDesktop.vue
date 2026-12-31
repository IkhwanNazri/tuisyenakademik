<script setup>
/**
 * Dashboard ibu bapa di desktop: papan yang sama dengan admin (gaya laporan pegawai bertugas).
 * Semua kad mengikut anak yang dipilih, kecuali jumlah dibayar dan aktiviti.
 */
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { ikonKalendar, ikonKadBank, ikonTambahOrang } from '../../../ikon/biskit.js'
import KodQr from '../../../Components/KodQr.vue'
import PilihAnak from '../../../Components/PilihAnak.vue'
import KepalaPapan from '../Papan/KepalaPapan.vue'
import KadStatistik from '../Papan/KadStatistik.vue'
import KadKapsul from '../Papan/KadKapsul.vue'
import KalenderMini from '../Papan/KalenderMini.vue'
import { KAD_PUTIH } from '../Papan/utiliti'
import KadKelasAkanDatang from './KadKelasAkanDatang.vue'
import YuranSetahun from './YuranSetahun.vue'
import SenaraiKehadiran from './SenaraiKehadiran.vue'
import SenaraiAktiviti from './SenaraiAktiviti.vue'
import '../Papan/papan-pemuka.css'

const props = defineProps({
    anak: { type: Array, required: true },
    semasa: { type: Object, default: null },
    jumlahBayaran: { type: Number, required: true },
    tahun: { type: Number, required: true },
    transaksi: { type: Array, required: true },
    kalendar: { type: Array, required: true },
})
const dipilih = defineModel({ type: Number })

const TINDAKAN = [
    { label: 'Bayar yuran', href: '/user/bayaran', ikon: ikonKadBank, gaya: 'butang-ungu' },
    { label: 'Jadual', href: '/user/jadual', ikon: ikonKalendar, gaya: 'butang-kaca' },
    { label: 'Daftar anak lain', href: '/daftar', ikon: ikonTambahOrang, gaya: 'butang-kaca' },
]

// Jadual kelas anak ini + acara pusat
const kalendarAnak = computed(() => props.kalendar.filter((k) => k.jenis === 'acara' || k.tajuk === props.semasa?.kelas))

const statistik = computed(() => {
    const { yuran, kehadiran } = props.semasa
    return [
        { kunci: 'baki', tajuk: 'Baki yuran bulan ini', nilai: yuran.baki, unit: 'ringgit', href: '/user/bayaran', nota: { arah: 'sama', nilai: `RM${yuran.dibayar}`, teks: 'sudah dibayar' } },
        { kunci: 'hadir', tajuk: 'Hadir bulan ini', nilai: kehadiran.hadir, unit: 'kali', nota: { arah: 'sama', nilai: kehadiran.kelas, teks: 'kelas setakat ini' } },
        { kunci: 'kutipan', tajuk: 'Jumlah dibayar', nilai: props.jumlahBayaran, unit: 'ringgit', nota: { arah: 'sama', nilai: props.anak.length, teks: 'anak berdaftar' } },
    ]
})
</script>

<template>
    <div class="papan-pemuka pb-2 text-[#1E1B3A] dark:text-[#EEEBFA]">
        <div class="bentuk-bekas grid gap-5 bg-white/40 p-5 ring-1 ring-white/70 dark:bg-white/[.02] dark:ring-white/[.06] lg:p-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="min-w-0 space-y-5">
                <KepalaPapan :tindakan="TINDAKAN" />
                <PilihAnak v-model="dipilih" :anak="anak" />

                <KadKelasAkanDatang v-if="semasa" :key="dipilih" :kelas="semasa.kelasAkanDatang" :nama="semasa.nama" />

                <div class="grid grid-cols-12 gap-4">
                    <template v-if="semasa">
                        <div v-for="(kad, i) in statistik" :key="kad.kunci" data-kad class="kad-masuk bentuk-kad col-span-6 lg:col-span-4" :style="{ '--k': i }">
                            <KadStatistik :kad="kad" :indeks="i" />
                        </div>
                        <div data-kad class="kad-masuk bentuk-kad col-span-12 min-w-0 2xl:col-span-7" style="--k: 3"><KadKapsul :kalender="kalendarAnak" /></div>
                        <section data-kad :class="KAD_PUTIH" class="kad-masuk col-span-12 2xl:col-span-5" style="--k: 4">
                            <h2 class="mb-3 text-[16px] font-semibold">Kehadiran {{ semasa.nama }}</h2>
                            <SenaraiKehadiran :kehadiran="semasa.kehadiran" />
                        </section>
                        <section data-kad :class="KAD_PUTIH" class="kad-masuk col-span-12" style="--k: 5">
                            <h2 class="mb-3 text-[16px] font-semibold">Yuran {{ tahun }}</h2>
                            <YuranSetahun :status="semasa.statusBulanan" />
                        </section>
                    </template>
                    <section data-kad :class="KAD_PUTIH" class="kad-masuk col-span-12" style="--k: 6">
                        <div class="flex items-center justify-between">
                            <h2 class="text-[16px] font-semibold">Aktiviti terkini</h2>
                            <Link href="/user/sejarah" class="text-[13px] font-medium text-[#4B2E91] hover:underline dark:text-[#C4B5FD]">Lihat semua</Link>
                        </div>
                        <SenaraiAktiviti :transaksi="transaksi" />
                    </section>
                </div>
            </div>

            <aside class="grid content-start gap-5 md:grid-cols-2 xl:grid-cols-1">
                <section aria-label="Kalendar kelas" :class="KAD_PUTIH" class="!h-auto"><KalenderMini :acara="kalendarAnak" /></section>
                <section v-if="semasa?.pelajar_id" :class="KAD_PUTIH" class="!h-auto text-center">
                    <h2 class="text-[16px] font-semibold">QR kehadiran</h2>
                    <p class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">{{ semasa.nama }}</p>
                    <KodQr :pelajar-id="semasa.pelajar_id" :nama="semasa.nama" class="mx-auto mt-3 max-w-[200px]" />
                </section>
            </aside>
        </div>
    </div>
</template>
