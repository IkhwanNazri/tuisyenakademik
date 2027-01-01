<script setup>
import { computed, nextTick, ref } from 'vue'
import { Head, useForm, usePage } from '@inertiajs/vue3'
import Stepper, { Step } from '../../Components/VueBits/Stepper.vue'
import CountUp from '../../Components/CountUp.vue'
import BintangLapan from './BintangLapan.vue'
import PanelRingkasan from './PanelRingkasan.vue'
import LangkahKelas from './LangkahKelas.vue'
import LangkahPelajar from './LangkahPelajar.vue'
import LangkahPenjaga from './LangkahPenjaga.vue'
import AlertSudahDaftar from './AlertSudahDaftar.vue'
import { semakLangkah, langkahBagiRalat, semakSudahDaftar } from './semakan.js'

// Borang pendaftaran awam. Data datang dari DaftarController@create (config/pakej.php)
const props = defineProps({
    sesi: { type: Number, required: true },
    senaraiKelas: { type: Array, required: true },
    akaun: { type: Object, default: null }, // ada = ibu bapa sudah login, daftar anak lain
    passwordMinimum: { type: Number, default: 8 },
    kelasDipilih: { type: String, default: '' }, // dari link satu kelas, laman utama atau bot
    lokasi: { type: Array, required: true },
})

// Anak kedua: maklumat penjaga sudah ada, jadi langkah Penjaga tidak perlu
const penjagaLengkap = Boolean(props.akaun?.telefon && props.akaun?.alamat)
const JUMLAH_LANGKAH = penjagaLengkap ? 2 : 3
const logo = '/images/logo-pwa.webp'

const form = useForm({
    kelas: props.kelasDipilih,
    subjek: [], // hanya kelas dengan pilih_subjek
    bayaran: 'penuh', // penuh | pendaftaran
    student_name: '', mykid: '', tiada_mykid: false, umur: '', gender: '',
    guardian_first_name: props.akaun?.nama ?? '', guardian_mobile: props.akaun?.telefon ?? '',
    alamat: props.akaun?.alamat ?? '', guardian_ic: '', guardian_email: props.akaun?.email ?? '',
    password: '', password_confirmation: '',
})

// ---------- Kelas & bayaran ----------
const kelas = computed(() => props.senaraiKelas.find((k) => k.nama === form.kelas) ?? null)
const bayaran = computed(() => kelas.value?.[form.bayaran === 'pendaftaran' ? 'pendaftaran' : 'jumlah'] ?? 0)

// ---------- Langkah ----------
const langkah = ref(1)
const ralatSetempat = ref({})
const kandungan = ref(null)

// Ralat dari server + ralat yang disemak di browser
const ralat = computed(() => ({ ...form.errors, ...ralatSetempat.value }))
const ralatUmum = computed(() => usePage().props.flash?.error)
const tajuk = computed(() => [kelas.value ? `Daftar ${kelas.value.nama}` : `Pilih Kelas ${props.sesi}`, 'Maklumat Pelajar', 'Maklumat Penjaga'][langkah.value - 1])
const nota = computed(() => [
    kelas.value ? `Sesi ${props.sesi}` : 'Pilih kelas yang sesuai.',
    'Sila isi maklumat anak/jagaan anda',
    'Maklumat perhubungan kecemasan & urusan rasmi',
][langkah.value - 1])

// ---------- MyKid / IC penjaga / email sudah didaftarkan ----------
const alert = ref(null)
const menyemak = ref(false)

/** Pulangkan true jika boleh teruskan. */
const semakPendua = async () => {
    menyemak.value = true
    const medan = await semakSudahDaftar(langkah.value, form, props.akaun !== null)
    menyemak.value = false
    if (!medan) return true

    alert.value.buka(medan, form[medan])
    return false
}
const tandaPendua = (medan, mesej) => {
    ralatSetempat.value = { [medan]: mesej }
    fokusRalatPertama()
}

const teksButang = computed(() => {
    if (form.processing) return 'Menghantar...'
    if (menyemak.value) return 'Menyemak...'
    return langkah.value === JUMLAH_LANGKAH ? 'Hantar' : 'Teruskan'
})

const fokusRalatPertama = async () => {
    await nextTick()
    const sasaran = kandungan.value.querySelector('.stepper__pane:not(.stepper__pane--leaving) [aria-invalid="true"], [role="alert"]')
    sasaran?.focus({ preventScroll: true })
    sasaran?.scrollIntoView({ block: 'center', behavior: 'smooth' })
}

// Benarkan ke `sasaran` hanya jika semua langkah sebelumnya lengkap
const pergi = async (sasaran) => {
    if (menyemak.value || form.processing) return

    for (let n = 1; n < sasaran; n++) {
        const jumpa = semakLangkah(n, form, { sudahLogin: props.akaun !== null, passwordMinimum: props.passwordMinimum, pilihSubjek: kelas.value?.pilih_subjek })

        if (Object.keys(jumpa).length) {
            ralatSetempat.value = jumpa
            langkah.value = n
            fokusRalatPertama()
            return
        }
    }

    ralatSetempat.value = {}
    if (sasaran > langkah.value && !(await semakPendua())) return

    if (sasaran > JUMLAH_LANGKAH) {
        hantar()
        return
    }

    langkah.value = sasaran
    window.scrollTo({ top: 0, behavior: 'smooth' })
}

const hantar = () => {
    form.post('/daftar', {
        preserveScroll: true,
        onError: (ralatServer) => {
            langkah.value = Math.min(langkahBagiRalat(ralatServer), JUMLAH_LANGKAH)
            fokusRalatPertama()
        },
    })
}
</script>

<template>
    <Head title="Daftar">
        <link head-key="lexend" rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600&display=swap" />
    </Head>

    <div class="halaman-daftar flex min-h-[100dvh] flex-col bg-[#E6E9F8] text-[#23256B] lg:grid lg:grid-cols-[minmax(0,1fr)_minmax(360px,440px)] lg:gap-4 lg:p-4">
        <!-- Kepala: telefon & tablet -->
        <header class="flex items-center justify-between bg-[#373A96] px-5 pb-10 pt-4 text-white lg:hidden">
            <a href="/"><img :src="logo" alt="Pusat Tuisyen Akademik Terbilang" class="h-14 brightness-0 invert" /></a>
            <BintangLapan :putaran="(langkah - 1) * 45" class="size-14 text-[#FFD84D]">
                <span class="text-sm font-semibold text-white" :aria-label="`Langkah ${langkah} daripada ${JUMLAH_LANGKAH}`">{{ langkah }}/{{ JUMLAH_LANGKAH }}</span>
            </BintangLapan>
        </header>

        <main class="lembaran relative -mt-6 flex w-full flex-1 flex-col bg-white px-4 sm:px-8 lg:mt-0 lg:min-h-[calc(100dvh-2rem)] xl:px-14">
            <div class="flex-1 mx-auto w-full max-w-3xl pb-8 pt-8 lg:pt-12">
                <h1 class="text-3xl font-semibold leading-tight tracking-[-.025em] sm:text-4xl">{{ tajuk }}</h1>
                <p class="mt-2 text-[#55588A]">{{ nota }}</p>

                <p v-if="ralatUmum" role="alert" tabindex="-1" class="squircle [--jejari:18px] mt-5 bg-[#FBE3E8] p-4 text-[#8E1B32]">{{ ralatUmum }}</p>

                <!-- Vue Bits Stepper: penunjuk langkah + peralihan slide ikut arah -->
                <form ref="kandungan" class="mt-6" novalidate @submit.prevent="pergi(langkah + 1)">
                    <Stepper
                        :step="langkah" :on-step-change="pergi" linear
                        theme="light" accent-color="#373A96" :frame="false" :show-footer="false" width="100%" :radius="22"
                        :style="{ '--stepper-ink': '#23256B', '--stepper-muted': '#55588A' }"
                    >
                        <Step title="Kelas">
                            <LangkahKelas :form="form" :ralat="ralat" :senarai-kelas="senaraiKelas" :kelas="kelas" :lokasi="lokasi" :sesi="sesi" :sudah-login="akaun !== null" />
                        </Step>
                        <Step title="Pelajar">
                            <LangkahPelajar :form="form" :ralat="ralat" />
                        </Step>
                        <Step v-if="!penjagaLengkap" title="Penjaga">
                            <LangkahPenjaga :password-minimum="passwordMinimum" :akaun="akaun" :form="form" :ralat="ralat" />
                        </Step>
                    </Stepper>
                    <button type="submit" class="hidden" tabindex="-1" aria-hidden="true"></button>
                </form>
            </div>

            <!-- Bar tindakan: sentiasa di bawah skrin -->
            <div class="bar-tindakan squircle [--jejari:28px] sticky bottom-3 z-10 mb-3 flex items-center gap-2 p-2.5 lg:ml-auto lg:mr-[max(0px,calc((100%-48rem)/2))]">
                <div class="min-w-0 flex-1 pl-3 lg:hidden">
                    <p class="text-xl font-semibold leading-tight">RM<CountUp :ke="bayaran" :tempoh="600" /></p>
                    <p class="truncate text-xs text-[#474A7D]">{{ kelas?.nama ?? 'Belum pilih kelas' }}</p>
                </div>
                <button v-if="langkah > 1" type="button" class="butang squircle [--jejari:20px] bg-[#DDE0F4] px-4 sm:px-6" aria-label="Kembali" :disabled="form.processing" @click="pergi(langkah - 1)">
                    <!-- Telefon: anak panah sahaja, supaya harga muat -->
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="size-5 sm:hidden" aria-hidden="true"><path d="m15 5-7 7 7 7" /></svg>
                    <span class="hidden sm:inline">Kembali</span>
                </button>
                <button type="button" class="butang squircle [--jejari:20px] bg-[#373A96] px-5 text-white hover:bg-[#2B2E80] sm:px-8" :disabled="form.processing || menyemak" @click="pergi(langkah + 1)">
                    {{ teksButang }}<span v-if="langkah === JUMLAH_LANGKAH && !form.processing && !menyemak" class="hidden sm:inline">&nbsp;pendaftaran</span>
                </button>
            </div>
        </main>

        <PanelRingkasan
            class="sticky top-4 hidden h-[calc(100dvh-2rem)] min-h-[760px] lg:flex"
            :kelas="kelas" :nama-pelajar="form.student_name" :bayaran="bayaran" :pendaftaran-sahaja="form.bayaran === 'pendaftaran'" :putaran="(langkah - 1) * 45" :sesi="sesi"
        />

        <AlertSudahDaftar ref="alert" :sudah-login="akaun !== null" @tutup="tandaPendua" />
    </div>
</template>

<style>
/* Squircle: Chrome & Edge guna corner-shape, browser lain dapat sudut bulat biasa */
.squircle { border-radius: var(--jejari, 24px); }
@supports (corner-shape: squircle) {
    .squircle { border-radius: calc(var(--jejari, 24px) * 1.7); corner-shape: squircle; }
}

/* Lembaran borang: naik menutup kepala di telefon, kad penuh di desktop */
.halaman-daftar .lembaran { border-radius: 32px 32px 0 0; }
@media (min-width: 1024px) {
    .halaman-daftar .lembaran { border-radius: 36px; }
    @supports (corner-shape: squircle) {
        .halaman-daftar .lembaran { border-radius: 61px; corner-shape: squircle; }
    }
}

.halaman-daftar { font-family: 'Lexend', system-ui, sans-serif; }

/* Bar kaca: kandungan mengalir di bawahnya */
.halaman-daftar .bar-tindakan {
    background: rgba(255, 255, 255, .78);
    backdrop-filter: blur(20px) saturate(180%);
    box-shadow: 0 12px 32px -12px rgba(35, 37, 107, .35);
}

.halaman-daftar .butang {
    height: 3rem;
    flex: none;
    font-size: .9375rem;
    font-weight: 600;
    transition: transform .12s ease-out, background-color .15s ease;
}
.halaman-daftar .butang:active { transform: scale(.97); }
.halaman-daftar .butang:disabled { opacity: .6; }
.halaman-daftar .butang:focus-visible { outline: 3px solid #FFD84D; outline-offset: 2px; }

@media (prefers-reduced-transparency: reduce) {
    .halaman-daftar .bar-tindakan { background: #fff; backdrop-filter: none; }
}
@media (prefers-reduced-motion: reduce) {
    .halaman-daftar .butang:active { transform: none; }
}
</style>
