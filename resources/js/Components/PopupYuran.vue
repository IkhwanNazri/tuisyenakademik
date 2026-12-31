<script setup>
/**
 * Yuran bulan ini belum dibayar:
 * - popup keluar sekali setiap kali login
 * - banner kekal di dashboard sehingga habis dibayar
 */
import { computed, onMounted, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import CountUp from './CountUp.vue'
import { rm } from '../composables/format.js'

const props = defineProps({
    senarai: { type: Array, required: true }, // [{ daftar_id, nama, kelas, bulan, tahun, dibayar, baki }]
    tanpaBanner: { type: Boolean, default: false }, // telefon: baki sudah ada dalam jalur peringatan
    kunci: { type: String, required: true },  // bertukar setiap kali login
})

const NAMA_SIMPANAN = 'popup-yuran-ditutup'

const popup = ref(null)
const sedangBayar = ref(null) // daftar_id yang sedang dihantar

const tempoh = computed(() => `${props.senarai[0].bulan} ${props.senarai[0].tahun}`)
const jumlahBaki = computed(() => props.senarai.reduce((jumlah, s) => jumlah + s.baki, 0))
const bakiBulat = computed(() => Number.isInteger(jumlahBaki.value))

const buka = () => popup.value.showModal()
const tutup = () => popup.value.close()
const ingatDitutup = () => sessionStorage.setItem(NAMA_SIMPANAN, props.kunci)

// Tekan kawasan gelap di luar kad = tutup
const tekanLuar = (e) => {
    if (e.target === popup.value) tutup()
}

const bayar = (yuran) => {
    router.post('/pay-yuran', {
        type: 'monthly',
        daftar_id: yuran.daftar_id,
        bulan: yuran.bulan,
        tahun: yuran.tahun,
        amount: yuran.baki,
    }, {
        preserveScroll: true,
        onStart: () => { sedangBayar.value = yuran.daftar_id },
        onSuccess: tutup, // kembali ke dashboard = ada mesej ralat untuk dibaca
        onFinish: () => { sedangBayar.value = null },
    })
}

onMounted(() => {
    if (sessionStorage.getItem(NAMA_SIMPANAN) !== props.kunci) buka()
})
</script>

<template>
    <!-- BANNER -->
    <section v-if="!tanpaBanner" class="flex items-center gap-3 rounded-2xl bg-amber-100 py-2.5 pl-4 pr-2.5 text-amber-950 md:p-4">
        <p class="min-w-0 flex-1 text-sm">
            <span class="block font-semibold md:inline">Yuran {{ tempoh }}<span class="hidden md:inline"> belum selesai.</span></span>
            Baki {{ rm(jumlahBaki) }}
        </p>
        <button type="button" class="h-11 shrink-0 rounded-full bg-amber-950 px-5 text-sm font-medium text-white active:scale-[.97]" @click="buka">
            <span class="md:hidden">Bayar</span><span class="hidden md:inline">Lihat dan bayar</span>
        </button>
    </section>

    <!-- POPUP: di luar AppLayout supaya jarak (space-y) di situ tidak mengubah kedudukannya -->
    <Teleport to="body">
        <dialog ref="popup" class="popup-yuran" aria-labelledby="tajuk-popup-yuran" @click="tekanLuar" @close="ingatDitutup">
            <div class="p-6">
                <h2 id="tajuk-popup-yuran" class="text-lg font-semibold">Yuran {{ tempoh }}</h2>

                <p class="mt-3 text-4xl font-semibold tracking-tight text-purple-900 dark:text-purple-200">
                    <template v-if="bakiBulat">RM <CountUp :ke="jumlahBaki" :tempoh="700" /></template>
                    <template v-else>{{ rm(jumlahBaki) }}</template>
                </p>
                <p class="mt-1 text-sm text-[#6B6680] dark:text-[#A9A4C0]">Baki yang belum dibayar</p>

                <ul class="mt-5 divide-y divide-[#EEEAF6] dark:divide-white/10">
                    <li v-for="yuran in senarai" :key="yuran.daftar_id" class="flex items-center gap-3 py-3">
                        <div class="min-w-0 flex-1">
                            <p class="break-words font-medium">{{ yuran.nama }}</p>
                            <p class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">{{ yuran.kelas }}</p>
                            <p v-if="yuran.dibayar > 0" class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">Sudah bayar {{ rm(yuran.dibayar) }}</p>
                        </div>
                        <button
                            type="button" :disabled="sedangBayar !== null"
                            class="h-11 shrink-0 rounded-full bg-purple-900 px-5 text-sm font-medium text-white transition hover:bg-purple-800 active:scale-[.97] disabled:opacity-50"
                            @click="bayar(yuran)"
                        >
                            {{ sedangBayar === yuran.daftar_id ? 'Membuka...' : `Bayar ${rm(yuran.baki)}` }}
                        </button>
                    </li>
                </ul>

                <div class="mt-4 flex items-center justify-between gap-3">
                    <a href="/user/bayaran" class="py-3 text-sm font-medium text-purple-800 underline underline-offset-4 dark:text-purple-300">Bayar separuh</a>
                    <button type="button" class="h-11 rounded-full px-5 text-sm font-medium ring-1 ring-[#E4DCF7] dark:ring-white/15" @click="tutup">Nanti dulu</button>
                </div>
            </div>
        </dialog>
    </Teleport>
</template>

<style>
.popup-yuran {
    width: min(100% - 24px, 440px);
    max-height: calc(100dvh - 24px);
    margin: auto;
    padding: 0;
    overflow-y: auto;
    border: 0;
    border-radius: 28px;
    background: #fff;
    color: #29233F;
    opacity: 0;
    transform: translateY(24px) scale(.98);
    transition: opacity .2s ease, transform .35s cubic-bezier(.2, .9, .3, 1), overlay .35s allow-discrete, display .35s allow-discrete;
}
@supports (corner-shape: squircle) {
    .popup-yuran { border-radius: 48px; corner-shape: squircle; }
}
.popup-yuran[open] { opacity: 1; transform: none; }
.popup-yuran::backdrop { background: rgba(28, 20, 60, .5); }
.dark .popup-yuran { background: #1A1826; color: #EEEBFA; }

@starting-style {
    .popup-yuran[open] { opacity: 0; transform: translateY(24px) scale(.98); }
}
/* Telefon: naik dari bawah, dekat dengan ibu jari */
@media (max-width: 639px) {
    .popup-yuran { margin-bottom: 12px; }
}
@media (prefers-reduced-motion: reduce) {
    .popup-yuran, .popup-yuran[open] { transform: none; }
}
</style>
