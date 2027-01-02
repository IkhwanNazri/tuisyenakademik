<script setup>
/**
 * Bayaran yuran (ibu bapa). Direka untuk telefon dahulu:
 * atas = berapa perlu bayar, tengah = pilihan, bawah (zon ibu jari) = butang bayar.
 */
import { computed, nextTick, onMounted, ref, watch } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'
import { rm } from '../../composables/format.js'
import { useAnakDipilih } from '../../composables/useAnakDipilih.js'
import Ikon from '../../Components/Ikon.vue'
import { ikonKiri } from '../../ikon/biskit.js'

const props = defineProps({
    anak: { type: Array, required: true }, // [{ daftar_id, nama, kelas, yuran, baki_daftar, status }]
    senaraiBulan: { type: Array, required: true },
    senaraiTahun: { type: Array, required: true },
    bulanIni: { type: String, required: true },
    tahunIni: { type: Number, required: true },
})

const JENIS = [
    { nilai: 'monthly', label: 'Yuran' },
    { nilai: 'module', label: 'Modul' },
    { nilai: 'other', label: 'Lain-lain' },
]

const { dipilih: daftarId } = useAnakDipilih(() => props.anak)
// Baki pendaftaran wajib dijelaskan, jadi dibuka dahulu
const jenis = ref(props.anak.find((a) => a.daftar_id === daftarId.value)?.baki_daftar > 0 ? 'registration' : 'monthly')
const bulan = ref(props.bulanIni)
const tahun = ref(props.tahunIni)
const pilihan = ref('penuh') // penuh | separuh | lain
const taip = ref('')
const menghantar = ref(false)

const pelajar = computed(() => props.anak.find((a) => a.daftar_id === daftarId.value))
const bulanan = computed(() => jenis.value === 'monthly')
const bakiDaftar = computed(() => jenis.value === 'registration')
const adaBaki = computed(() => bulanan.value || bakiDaftar.value) // ada jumlah tetap: butang Penuh/Lain
const senaraiJenis = computed(() => (pelajar.value?.baki_daftar > 0 ? [{ nilai: 'registration', label: 'Baki daftar' }, ...JENIS] : JENIS))
const status = computed(() => (bakiDaftar.value
    ? { baki: pelajar.value.baki_daftar, minimum: 1, dibayar: 0 }
    : pelajar.value?.status[tahun.value][bulan.value]))
const selesai = computed(() => bulanan.value && status.value.baki <= 0 && pelajar.value.yuran > 0)
const tiadaYuran = computed(() => bulanan.value && pelajar.value?.yuran <= 0)
const bolehSeparuh = computed(() => bulanan.value && status.value.minimum < status.value.baki)

const amaun = computed(() => {
    if (adaBaki.value && pilihan.value === 'penuh') return status.value.baki
    if (bulanan.value && pilihan.value === 'separuh') return status.value.minimum
    return Math.round((parseFloat(taip.value.replace(',', '.')) || 0) * 100) / 100
})

const ralat = computed(() => {
    if (tiadaYuran.value) return 'Yuran kelas ini belum ditetapkan. Sila hubungi admin.'
    if (selesai.value || !amaun.value) return ''
    const minimum = adaBaki.value ? Math.min(status.value.minimum, status.value.baki) : 1
    const maksimum = adaBaki.value ? status.value.baki : 9999
    if (amaun.value < minimum) return `Bayaran minimum ${rm(minimum)}`
    if (amaun.value > maksimum) return `Bayaran maksimum ${rm(maksimum)}`
    return ''
})

const boleh = computed(() => !selesai.value && !tiadaYuran.value && amaun.value > 0 && !ralat.value && !menghantar.value)
const ralatServer = computed(() => Object.values(usePage().props.errors ?? {})[0])

const labelButang = computed(() => {
    if (menghantar.value) return 'Membuka...'
    if (selesai.value) return status.value.tutup ? 'Tiada yuran' : 'Sudah dibayar'
    return amaun.value > 0 ? `Bayar ${rm(amaun.value)}` : 'Masukkan amaun'
})

const titik = (nama) => {
    const s = pelajar.value.status[tahun.value][nama]
    if (!s.tutup && pelajar.value.yuran > 0 && s.baki <= 0) return 'bg-emerald-500'
    return s.dibayar > 0 ? 'bg-amber-500' : 'bg-transparent'
}

// Bulan terpilih sentiasa di tengah jalur
const jalur = ref(null)
const pusatkan = (lembut = true) => nextTick(() => {
    const kotak = jalur.value
    const butang = kotak?.querySelector('[aria-checked="true"]')
    if (!butang) return
    const tenang = window.matchMedia('(prefers-reduced-motion: reduce)').matches
    kotak.scrollTo({
        left: butang.offsetLeft - (kotak.clientWidth - butang.offsetWidth) / 2,
        behavior: lembut && !tenang ? 'smooth' : 'auto',
    })
})
watch([bulan, jenis], () => pusatkan())
onMounted(() => pusatkan(false))

// Tukar anak / bulan / jenis: mula semula dengan bayaran penuh
watch(daftarId, () => {
    if (pelajar.value.baki_daftar > 0) jenis.value = 'registration'
    else if (bakiDaftar.value) jenis.value = 'monthly'
})
// Baki habis dibayar: tab itu hilang
watch(() => pelajar.value?.baki_daftar, (baki) => { if (!(baki > 0) && bakiDaftar.value) jenis.value = 'monthly' })
watch([daftarId, bulan, tahun, jenis], () => {
    pilihan.value = 'penuh'
    taip.value = ''
})

// Ruang taip amaun jangan tersorok di belakang bar bayar
const ruangTaip = ref(null)
const pilihLain = () => {
    pilihan.value = 'lain'
    const tenang = window.matchMedia('(prefers-reduced-motion: reduce)').matches
    setTimeout(() => ruangTaip.value?.scrollIntoView({ block: 'center', behavior: tenang ? 'auto' : 'smooth' }), tenang ? 0 : 320)
}

const bayar = () => {
    if (!boleh.value) return
    router.post('/pay-yuran', {
        type: jenis.value,
        daftar_id: daftarId.value,
        bulan: bulanan.value ? bulan.value : null,
        tahun: bulanan.value ? tahun.value : null,
        amount: amaun.value,
    }, {
        preserveScroll: true,
        preserveState: true,
        onStart: () => { menghantar.value = true },
        onFinish: () => { menghantar.value = false },
    })
}
</script>

<template>
    <Head title="Bayaran yuran" />

    <AppLayout title="Bayaran" fokus>
        <div v-if="!anak.length" class="squircle mx-auto max-w-md bg-white p-8 text-center dark:bg-[#1A1826]">
            <p class="font-semibold text-[#2A2440] dark:text-[#EEEBFA]">Tiada rekod pelajar</p>
            <p class="mt-2 text-sm text-[#6B6680] dark:text-[#A9A4C0]">Rekod muncul selepas bayaran pendaftaran berjaya.</p>
            <Link href="/dashboard" class="squircle mt-6 grid h-12 place-items-center bg-purple-900 text-sm font-semibold text-white">Kembali ke Home</Link>
        </div>

        <form v-else class="mx-auto flex min-h-full w-full max-w-5xl flex-col text-[#2A2440] dark:text-[#EEEBFA] lg:grid lg:grid-cols-[minmax(0,1fr)_360px] lg:items-start lg:gap-6" novalidate @submit.prevent="bayar">
            <div class="flex-1 space-y-4 pb-4">
                <Link href="/dashboard" class="muncul -my-2 inline-flex h-11 items-center gap-2 text-sm font-medium text-purple-800 dark:text-purple-300">
                    <Ikon :ikon="ikonKiri" :tebal="2" class="text-xl" />
                    Home
                </Link>

                <p v-if="ralatServer" role="alert" class="squircle bg-red-50 p-4 text-sm text-red-700">{{ ralatServer }}</p>

                <!-- 1. Perkara paling penting: siapa, bulan apa, berapa baki -->
                <section class="muncul squircle squircle-besar bg-gradient-to-br from-[#7C3AED] to-[#3B1D8F] px-6 py-4 text-white sm:py-6 shadow-[0_20px_40px_-24px_rgba(76,29,149,.8)]" style="--i: 1" aria-live="polite">
                    <p class="text-sm text-violet-200">{{ bulanan ? `Baki yuran ${bulan} ${tahun}` : bakiDaftar ? 'Baki pendaftaran wajib dibayar' : 'Jumlah bayaran' }}</p>
                    <Transition name="angka" mode="out-in">
                        <p :key="`${daftarId}-${jenis}-${bulan}-${tahun}`" class="mt-1 text-[2.5rem] font-bold leading-tight tracking-tight tabular-nums">
                            {{ status.tutup ? 'Berhenti' : selesai ? 'Selesai' : rm(adaBaki ? status.baki : amaun) }}
                        </p>
                    </Transition>
                    <p class="mt-2 break-words text-base font-semibold">{{ pelajar.nama }}</p>
                    <p class="text-sm text-violet-200">
                        {{ pelajar.kelas }} · {{ rm(pelajar.yuran) }} sebulan
                    </p>
                </section>

                <!-- Pilih anak (jika lebih seorang) -->
                <fieldset v-if="anak.length > 1" class="muncul" style="--i: 2">
                    <legend class="sr-only">Pelajar</legend>
                    <div class="tanpa-skrol -mx-4 flex gap-2 overflow-x-auto px-4 sm:mx-0 sm:flex-wrap sm:px-0">
                        <label v-for="a in anak" :key="a.daftar_id" class="shrink-0">
                            <input v-model="daftarId" type="radio" name="anak" :value="a.daftar_id" class="peer sr-only">
                            <span class="squircle tekan flex h-12 max-w-[14rem] items-center bg-white px-4 text-sm font-medium peer-checked:bg-purple-900 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-violet-400 dark:bg-[#1A1826] dark:peer-checked:bg-violet-600">
                                <span class="truncate">{{ a.nama }}</span>
                            </span>
                        </label>
                    </div>
                </fieldset>

                <section class="muncul squircle squircle-besar space-y-5 bg-white p-4 dark:bg-[#1A1826] sm:p-6" style="--i: 3">
                    <!-- Jenis bayaran: penanda meluncur -->
                    <div class="squircle relative grid auto-cols-fr grid-flow-col bg-[#F3EFFA] p-1 dark:bg-white/5" role="radiogroup" aria-label="Jenis bayaran">
                        <span class="squircle luncur absolute inset-y-1 left-1 bg-white shadow-sm dark:bg-violet-600" :style="{ width: `calc((100% - 0.5rem) / ${senaraiJenis.length})`, transform: `translateX(${senaraiJenis.findIndex((j) => j.nilai === jenis) * 100}%)` }" aria-hidden="true"></span>
                        <label v-for="j in senaraiJenis" :key="j.nilai" class="relative">
                            <input v-model="jenis" type="radio" name="jenis" :value="j.nilai" class="peer sr-only">
                            <span class="squircle grid h-11 place-items-center text-sm font-medium text-[#6B6680] peer-checked:text-purple-900 peer-focus-visible:ring-2 peer-focus-visible:ring-violet-400 dark:text-[#A9A4C0] dark:peer-checked:text-white">{{ j.label }}</span>
                        </label>
                    </div>

                    <div v-if="bulanan">
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <p class="text-sm font-semibold">Bulan</p>
                            <select v-model.number="tahun" aria-label="Tahun" class="h-11 rounded-xl border-0 bg-[#F3EFFA] py-0 pl-3 pr-9 text-base font-medium focus:ring-2 focus:ring-violet-400 dark:bg-[#232033]">
                                <option v-for="t in senaraiTahun" :key="t" :value="t">{{ t }}</option>
                            </select>
                        </div>
                        <div ref="jalur" class="tanpa-skrol relative -mx-4 flex snap-x gap-2 overflow-x-auto px-4 py-1 sm:-mx-6 sm:px-6" role="radiogroup" aria-label="Bulan">
                            <button
                                v-for="b in senaraiBulan" :key="b" type="button" role="radio" :aria-checked="bulan === b"
                                class="squircle tekan flex h-16 w-16 shrink-0 snap-center flex-col items-center justify-center gap-1.5 text-sm font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-400"
                                :class="bulan === b ? 'bg-purple-900 text-white dark:bg-violet-600' : 'bg-[#F3EFFA] dark:bg-white/5'"
                                @click="bulan = b"
                            >
                                {{ b.slice(0, 3) }}
                                <span class="size-1.5 rounded-full" :class="titik(b)"></span>
                            </button>
                        </div>
                        <p class="mt-2 flex gap-4 text-xs text-[#6B6680] dark:text-[#A9A4C0]">
                            <span class="flex items-center gap-1.5"><span class="size-1.5 rounded-full bg-emerald-500"></span>Dibayar</span>
                            <span class="flex items-center gap-1.5"><span class="size-1.5 rounded-full bg-amber-500"></span>Separuh</span>
                        </p>
                    </div>

                    <!-- Amaun -->
                    <div v-if="selesai" class="squircle muncul bg-emerald-50 p-4 text-sm font-medium text-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-300">
                        {{ status.tutup ? 'Pelajar sudah berhenti. Tiada yuran untuk bulan ini.' : `Yuran ${bulan} ${tahun} sudah dibayar. Pilih bulan lain.` }}
                    </div>
                    <div v-else-if="!tiadaYuran">
                        <p class="mb-2 text-sm font-semibold">Amaun</p>
                        <div v-if="adaBaki" class="grid gap-2" :class="bolehSeparuh ? 'grid-cols-3' : 'grid-cols-2'">
                            <button
                                v-for="p in [
                                    { nilai: 'penuh', label: 'Penuh', nota: rm(status.baki) },
                                    ...(bolehSeparuh ? [{ nilai: 'separuh', label: 'Separuh', nota: rm(status.minimum) }] : []),
                                    { nilai: 'lain', label: 'Lain', nota: 'Taip' },
                                ]"
                                :key="p.nilai" type="button" :aria-pressed="pilihan === p.nilai"
                                class="squircle tekan flex min-h-[4rem] flex-col items-center justify-center px-1 ring-inset focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-400"
                                :class="pilihan === p.nilai ? 'bg-violet-100 text-purple-900 ring-2 ring-purple-800 dark:bg-violet-500/20 dark:text-white dark:ring-violet-400' : 'bg-[#F3EFFA] dark:bg-white/5'"
                                @click="p.nilai === 'lain' ? pilihLain() : (pilihan = p.nilai)"
                            >
                                <span class="text-sm font-semibold">{{ p.label }}</span>
                                <span class="text-xs tabular-nums opacity-75">{{ p.nota }}</span>
                            </button>
                        </div>

                        <div ref="ruangTaip" class="buka" :class="{ 'buka-ya': !adaBaki || pilihan === 'lain' }" :inert="adaBaki && pilihan !== 'lain'">
                            <div class="min-h-0 overflow-hidden">
                                <label class="squircle mt-2 flex h-16 items-center gap-3 bg-[#F3EFFA] px-4 focus-within:ring-2 focus-within:ring-inset focus-within:ring-violet-500 dark:bg-white/5">
                                    <span class="text-lg font-semibold">RM</span>
                                    <input v-model="taip" type="text" inputmode="decimal" enterkeyhint="done" autocomplete="off" placeholder="0.00" aria-label="Amaun dalam ringgit" :aria-invalid="Boolean(ralat)" class="h-full w-full min-w-0 border-0 bg-transparent p-0 text-2xl font-bold tabular-nums placeholder:text-[#B5B0C8] focus:ring-0">
                                </label>
                            </div>
                        </div>
                    </div>

                </section>
            </div>

            <!-- 3. Zon ibu jari: melekat di bawah (telefon), kad sisi (desktop) -->
            <div class="squircle dok sticky bottom-0 z-20 -mx-4 bg-white/95 px-4 pt-3 shadow-[0_-12px_30px_-20px_rgba(60,35,130,.5)] backdrop-blur  max-lg:pb-[max(env(safe-area-inset-bottom),16px)] dark:bg-[#1A1826]/95 sm:-mx-6 sm:px-6 lg:top-0 lg:mx-0 lg:mt-[3.75rem] lg:self-start lg:p-6">
                <dl class="mb-3 hidden space-y-2 text-sm lg:block">
                    <div class="flex justify-between gap-3"><dt class="opacity-70">Pelajar</dt><dd class="min-w-0 break-words text-right font-medium">{{ pelajar.nama }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="opacity-70">Untuk</dt><dd class="font-medium">{{ bulanan ? `${bulan} ${tahun}` : senaraiJenis.find((j) => j.nilai === jenis)?.label }}</dd></div>
                </dl>
                <button type="submit" :disabled="!boleh" class="squircle tekan flex h-14 w-full items-center justify-center gap-2 bg-purple-900 text-base font-semibold tabular-nums text-white hover:bg-purple-800 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-violet-300 disabled:bg-[#E4DEF0] disabled:text-[#6B6680] dark:bg-violet-600 dark:disabled:bg-white/10 dark:disabled:text-[#A9A4C0]">
                    <span v-if="menghantar" class="size-4 animate-spin rounded-full border-2 border-current border-t-transparent" aria-hidden="true"></span>
                    {{ labelButang }}
                </button>
                <p v-if="ralat" role="alert" class="goyang mt-2 text-center text-xs font-semibold text-red-600 dark:text-red-400">{{ ralat }}</p>
                <p v-else class="mt-2 text-center text-xs text-[#6B6680] dark:text-[#A9A4C0]">Bayaran selamat melalui ToyyibPay</p>
            </div>
        </form>
    </AppLayout>
</template>

<style scoped>
/* Squircle: Chrome/Edge/Android. Pelayar lain dapat bucu bulat biasa. */
.squircle { border-radius: 16px; }
.squircle-besar { border-radius: 28px; }
@supports (corner-shape: squircle) {
    .squircle { border-radius: 28px; corner-shape: squircle; }
    .squircle-besar { border-radius: 52px; }
}

/* Telefon: bar bayar rapat ke bawah skrin */
@media (max-width: 1023px) {
    .dok { border-bottom-left-radius: 0; border-bottom-right-radius: 0; }
}

.tekan { transition: transform .15s ease, background-color .2s ease, color .2s ease; touch-action: manipulation; }
.tekan:active:not(:disabled), input + .tekan:active { transform: scale(.96); }
.luncur { transition: transform .35s cubic-bezier(.2, .9, .3, 1); }

/* Masuk berperingkat */
.muncul { animation: muncul .45s cubic-bezier(.2, .9, .3, 1) both; animation-delay: calc(var(--i, 0) * 60ms); }
@keyframes muncul { from { opacity: 0; transform: translateY(12px); } }

.angka-enter-active, .angka-leave-active { transition: opacity .15s ease, transform .2s ease; }
.angka-enter-from { opacity: 0; transform: translateY(10px); }
.angka-leave-to { opacity: 0; transform: translateY(-10px); }

/* Ruang taip amaun terbuka lembut */
.buka { display: grid; grid-template-rows: 0fr; opacity: 0; transition: grid-template-rows .3s cubic-bezier(.2, .9, .3, 1), opacity .2s ease; }
.buka-ya { grid-template-rows: 1fr; opacity: 1; }

.goyang { animation: goyang .3s ease; }
@keyframes goyang { 25% { transform: translateX(-4px); } 75% { transform: translateX(4px); } }

@media (prefers-reduced-motion: reduce) {
    .muncul, .goyang { animation: none; }
    .tekan, .luncur, .buka, .angka-enter-active, .angka-leave-active { transition: none; }
}
</style>
