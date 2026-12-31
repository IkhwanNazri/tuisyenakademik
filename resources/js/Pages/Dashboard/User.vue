<script setup>
/**
 * Dashboard ibu bapa. Telefon dan desktop ada paparan berbeza.
 * Data: DashboardController@user
 */
import { computed, ref } from 'vue'
import { Head } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'
import PopupYuran from '../../Components/PopupYuran.vue'
import HeroTelefon from './IbuBapa/HeroTelefon.vue'
import PaparTelefon from './IbuBapa/PaparTelefon.vue'
import PaparDesktop from './IbuBapa/PaparDesktop.vue'
import { useIsMobile } from '../../composables/useIsMobile.js'

const props = defineProps({
    anak: { type: Array, required: true }, // [{ daftar_id, pelajar_id, nama, kelas, statusBulanan, yuran, kehadiran }]
    tahun: { type: Number, required: true },
    jumlahBayaran: { type: Number, required: true },
    yuranTertunggak: { type: Array, required: true },
    kunciPopup: { type: String, required: true },
    kalendar: { type: Array, required: true },
    transaksi: { type: Array, required: true },
    banner: { type: Array, required: true }, // diurus di /panel/banner
})

const telefon = useIsMobile()

const dipilih = ref(props.anak[0]?.daftar_id)
const semasa = computed(() => props.anak.find((a) => a.daftar_id === dipilih.value) ?? null)
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout title="Dashboard" :penuh="telefon">
        <HeroTelefon v-if="telefon" :anak="anak" />
        <div :class="telefon ? 'lembaran relative z-10 -mt-7 min-h-full space-y-5 px-4 pb-32 pt-5' : 'space-y-5'">
            <PopupYuran v-if="yuranTertunggak.length" :senarai="yuranTertunggak" :kunci="kunciPopup" />
            <p v-if="!anak.length" class="rounded-2xl bg-amber-100 p-4 text-sm text-amber-950">
                Tiada rekod pelajar lagi. Rekod akan muncul selepas pembayaran pendaftaran berjaya.
            </p>

            <PaparTelefon v-if="telefon" v-model="dipilih" :anak="anak" :semasa="semasa" :jumlah-bayaran="jumlahBayaran" :tahun="tahun" :transaksi="transaksi" :banner="banner" />
            <PaparDesktop v-else v-model="dipilih" :anak="anak" :semasa="semasa" :jumlah-bayaran="jumlahBayaran" :tahun="tahun" :transaksi="transaksi" :kalendar="kalendar" />
        </div>
    </AppLayout>
</template>

<style scoped>
/* Lembaran putih naik menutup hero */
.lembaran { border-radius: 30px 30px 0 0; background: #F8F5FD; }
.dark .lembaran { background: #0F0E17; }
</style>
