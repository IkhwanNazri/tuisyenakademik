<script setup>
import { computed, nextTick, ref, watch } from 'vue'
import { Head, useForm, usePage } from '@inertiajs/vue3'
import Stepper, { Step } from '../../Components/VueBits/Stepper.vue'
import CountUp from '../../Components/CountUp.vue'
import KepalaLangkah from './KepalaLangkah.vue'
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
    jenis: { type: String, default: '' }, // baru | lama, dari onboarding
})

// Anak kedua: maklumat penjaga sudah ada, jadi langkah Penjaga tidak perlu
const penjagaLengkap = Boolean(props.akaun?.telefon && props.akaun?.alamat)
const JUMLAH_LANGKAH = penjagaLengkap ? 2 : 3
const NAMA_LANGKAH = ['Kelas', 'Pelajar', 'Penjaga'].slice(0, JUMLAH_LANGKAH)
const bayaranAsal = props.jenis === 'lama' ? 'lama' : 'penuh'

const form = useForm({
    kelas: props.kelasDipilih,
    tingkatan: '', // hanya kelas dengan ikut_tingkatan
    subjek: [], // hanya kelas dengan pilih_subjek atau harga_subjek
    bayaran: bayaranAsal, // penuh = pelajar baru | lama = tanpa yuran pendaftaran
    cara: 'penuh', amaun: '', // sebahagian = bayar separuh atau lebih dahulu
    student_name: '', mykid: '', tiada_mykid: false, umur: '', gender: '',
    guardian_first_name: props.akaun?.nama ?? '', guardian_mobile: props.akaun?.telefon ?? '',
    alamat: props.akaun?.alamat ?? '', guardian_ic: '', guardian_email: props.akaun?.email ?? '',
    password: '', password_confirmation: '',
})

// ---------- Kelas & bayaran ----------
const kelas = computed(() => props.senaraiKelas.find((k) => k.nama === form.kelas) ?? null)
// jumlah dalam pakej sudah termasuk satu subjek
const subjekTambahan = computed(() => Math.max(0, form.subjek.length - 1) * (kelas.value?.harga_subjek ?? 0))
const bayaran = computed(() => (kelas.value?.jumlah ?? 0) + subjekTambahan.value - (form.bayaran === 'lama' ? kelas.value?.pendaftaran ?? 0 : 0))

const bayarSekarang = computed(() => (form.cara === 'sebahagian' ? Number(form.amaun) || 0 : bayaran.value))

// ---------- Langkah ----------
const langkah = ref(1)
const kelasDisahkan = ref(Boolean(props.kelasDipilih)) // false = masih pada senarai kelas
const diSenarai = computed(() => langkah.value === 1 && !(kelas.value && kelasDisahkan.value))
const ralatSetempat = ref({})
const kandungan = ref(null)

// Ralat dari server + ralat yang disemak di browser
const ralat = computed(() => ({ ...form.errors, ...ralatSetempat.value }))
const ralatUmum = computed(() => usePage().props.flash?.error)
const tajuk = computed(() => [diSenarai.value ? 'Pilih kelas anak anda' : 'Lengkapkan pilihan', 'Maklumat pelajar', 'Maklumat penjaga'][langkah.value - 1])
const nota = computed(() => [`Sesi ${props.sesi}`, 'Isi maklumat anak anda', 'Untuk dihubungi dan log masuk'][langkah.value - 1])

/** Tunjuk senarai kelas (false) atau satu kelas sahaja (true). */
const tunjukKelas = async (sah) => {
    kelasDisahkan.value = sah
    ralatSetempat.value = {}
    await nextTick()
    document.querySelector('.tajuk-halaman')?.focus({ preventScroll: true })
    window.scrollTo({ top: 0 })
}
watch(() => form.kelas, () => {
    form.subjek = []
    form.tingkatan = ''
    form.bayaran = bayaranAsal
    form.cara = 'penuh'
    form.amaun = ''
})
const kembali = () => {
    if (langkah.value > 1) return pergi(langkah.value - 1)
    if (!diSenarai.value) return tunjukKelas(false)
    window.location.href = props.jenis ? '/mula' : '/'
}

// Ralat hilang sebaik medan itu dibetulkan. Sebahagian medan berkongsi ralat.
const RALAT_BERKAIT = { tiada_mykid: ['mykid'], password: ['password', 'password_confirmation'], bayaran: ['subjek', 'amaun'], cara: ['amaun'], subjek: ['subjek', 'amaun'] }
Object.keys(form.data()).forEach((medan) => watch(() => form[medan], () => {
    const sasaran = RALAT_BERKAIT[medan] ?? [medan]
    const kena = (kunci) => sasaran.some((s) => kunci === s || kunci.startsWith(`${s}.`))
    ralatSetempat.value = Object.fromEntries(Object.entries(ralatSetempat.value).filter(([kunci]) => !kena(kunci)))
    const dariServer = Object.keys(form.errors).filter(kena)
    if (dariServer.length) form.clearErrors(...dariServer)
}))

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
    if (diSenarai.value && kelas.value) return tunjukKelas(true)

    for (let n = 1; n < sasaran; n++) {
        const jumpa = semakLangkah(n, form, { sudahLogin: props.akaun !== null, passwordMinimum: props.passwordMinimum, pilihSubjek: kelas.value?.pilih_subjek, subjekBebas: kelas.value?.subjek_bebas, tahap: kelas.value?.tahap ?? Object.keys(kelas.value?.ikut_tingkatan ?? {}), jumlah: bayaran.value })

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
        <link head-key="poppins" rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" />
    </Head>

    <div class="halaman-daftar min-h-[100dvh] text-[#24124F] lg:grid lg:grid-cols-[minmax(0,1fr)_minmax(360px,440px)] lg:gap-4 lg:p-4">
        <main class="lembaran flex min-h-[100dvh] flex-col lg:min-h-[calc(100dvh-2rem)]">
            <KepalaLangkah :tajuk="tajuk" :nota="nota" :senarai="NAMA_LANGKAH" :langkah="langkah" :hias="diSenarai" @pergi="pergi" @kembali="kembali" />

            <div class="mx-auto w-full max-w-3xl flex-1 px-4 pb-6 sm:px-8">
                <p v-if="ralatUmum" role="alert" tabindex="-1" class="squircle [--jejari:20px] mb-4 mt-2 bg-[#FBE3E8] p-4 text-[#8E1B32]">{{ ralatUmum }}</p>

                <!-- Vue Bits Stepper: peralihan slide ikut arah. Penunjuk langkah ada dalam KepalaLangkah -->
                <form ref="kandungan" novalidate @submit.prevent="pergi(langkah + 1)">
                    <Stepper
                        :step="langkah" :on-step-change="pergi" linear
                        theme="light" accent-color="#43209C" :frame="false" :show-footer="false" width="100%" :radius="22"
                        :style="{ '--stepper-ink': '#24124F', '--stepper-muted': '#5C5280' }"
                    >
                        <Step title="Kelas">
                            <LangkahKelas :form="form" :ralat="ralat" :senarai-kelas="senaraiKelas" :kelas="kelas" :kelas-disahkan="kelasDisahkan"
                            :jenis="jenis"
                            :lokasi="lokasi" :sudah-login="akaun !== null" @tukar="tunjukKelas(false)" />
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

            <!-- Bar kaca terapung: sentiasa di bawah skrin -->
            <div class="bar-tindakan squircle [--jejari:28px] sticky z-10 mx-3 p-2.5 text-white sm:mx-8">
                <div class="flex items-center gap-2">
                    <p class="min-w-0 flex-1 pl-2.5 text-lg font-bold leading-tight"><span class="text-[.9375rem] font-medium max-[420px]:block">{{ form.cara === 'sebahagian' ? 'Bayar sekarang: ' : 'Jumlah: ' }}</span>RM<CountUp :ke="bayarSekarang" :tempoh="600" /></p>
                    <!-- Telefon: butang kembali ada di kepala sahaja -->
                    <button v-if="!diSenarai" type="button" class="butang squircle [--jejari:18px] kaca-gelap hidden w-[3.25rem] place-items-center lg:grid" aria-label="Kembali" :disabled="form.processing" @click="kembali">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="size-5" aria-hidden="true"><path d="m15 5-7 7 7 7" /></svg>
                    </button>
                    <button type="button" class="butang squircle [--jejari:18px] kilat-kuning flex shrink-0 items-center justify-center gap-2 px-6 text-[#24124F]" :disabled="form.processing || menyemak" @click="pergi(langkah + 1)">
                        {{ teksButang }}
                        <svg v-if="!form.processing && !menyemak" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="size-5" aria-hidden="true"><path d="M4 12h16m-6-6 6 6-6 6" /></svg>
                    </button>
                </div>
            </div>
        </main>

        <PanelRingkasan :bil-subjek="form.subjek.length"
            class="sticky top-4 hidden h-[calc(100dvh-2rem)] min-h-[760px] lg:flex"
            :kelas="kelas" :nama-pelajar="form.student_name" :bayaran="bayaran" :pelajar-lama="form.bayaran === 'lama'" :putaran="(langkah - 1) * 45" :sesi="sesi"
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

.halaman-daftar { font-family: 'Poppins', system-ui, sans-serif; }
.halaman-daftar .stepper__header { display: none; }
.halaman-daftar .stepper__body { padding-top: .75rem; }
.halaman-daftar .stepper__viewport { overflow: visible; } /* bayang kaca tidak terpotong */
.halaman-daftar .lembaran { overflow-x: clip; }

/* Latar berwarna, supaya kaca ada sesuatu untuk ditembusi */
.halaman-daftar .lembaran {
    background:
        radial-gradient(60% 180px at 100% 540px, rgba(255, 211, 40, .38), transparent),
        radial-gradient(70% 270px at 0% 640px, rgba(132, 92, 236, .34), transparent),
        radial-gradient(70% 320px at 100% 900px, rgba(214, 140, 240, .32), transparent),
        #EFE8FD;
}
@media (min-width: 1024px) { .halaman-daftar { background: #E2D8F8; } }

/* Kaca terang: medan, pilihan dan kad. Tiada border, tepinya daripada cahaya dan bayang */
.halaman-daftar .kaca {
    background: linear-gradient(180deg, rgba(255, 255, 255, .86), rgba(255, 255, 255, .56));
    box-shadow: inset 0 1.5px 0 #fff, inset 0 -1px 0 rgba(255, 255, 255, .5), 0 8px 20px -10px rgba(59, 26, 147, .42);
}
.halaman-daftar .kaca:is(input, select, textarea):focus { box-shadow: inset 0 1.5px 0 #fff, 0 0 0 4px rgba(67, 32, 156, .4); }
.halaman-daftar .kaca--ralat { background: linear-gradient(180deg, rgba(255, 226, 232, .96), rgba(255, 205, 216, .8)); }

/* Kaca atas permukaan ungu */
.halaman-daftar .kaca-gelap {
    background: linear-gradient(180deg, rgba(255, 255, 255, .26), rgba(255, 255, 255, .1));
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, .4);
    backdrop-filter: blur(14px) saturate(150%);
}

/* Permukaan glossy */
.halaman-daftar header.kilat-ungu,
.halaman-daftar aside.kilat-ungu {
    background: radial-gradient(120% 90% at 12% 0%, #7A52E4 0%, rgba(122, 82, 228, 0) 60%), linear-gradient(165deg, #4D27B3 0%, #381790 55%, #2A0E70 100%);
    box-shadow: none;
}
.halaman-daftar .kilat-kuning {
    background: linear-gradient(180deg, #FFE985 0%, #FFD93F 46%, #FFCB14 54%, #FFC400 100%);
    box-shadow: inset 0 1.5px 0 rgba(255, 255, 255, .85), inset 0 -2px 3px rgba(176, 120, 0, .28);
}

.halaman-daftar .bar-tindakan {
    bottom: max(.75rem, env(safe-area-inset-bottom));
    margin-bottom: .75rem;
    background: linear-gradient(180deg, rgba(122, 82, 228, .86) 0%, rgba(74, 36, 174, .88) 42%, rgba(45, 16, 120, .92) 100%);
    backdrop-filter: blur(18px) saturate(170%);
    box-shadow: inset 0 1.5px 0 rgba(255, 255, 255, .45), 0 16px 32px -12px rgba(45, 16, 120, .65);
}
@media (prefers-reduced-transparency: reduce) {
    .halaman-daftar .kaca { background: #fff; }
    .halaman-daftar .bar-tindakan { background: #3B1A93; backdrop-filter: none; }
}
@media (min-width: 1024px) {
    .halaman-daftar .lembaran { border-radius: 32px; overflow: clip; }
    /* Desktop: bar bayaran kecil di tengah, tidak selebar halaman */
    .halaman-daftar .bar-tindakan { --jejari: 22px; width: 26rem; max-width: calc(100% - 4rem); margin-inline: auto; padding: .375rem; }
    .halaman-daftar .bar-tindakan .butang { --jejari: 14px; height: 2.75rem; font-size: .9375rem; }
    .halaman-daftar .bar-tindakan .butang[aria-label] { width: 2.75rem; }
}

.halaman-daftar .butang {
    height: 3.25rem;
    font-size: 1.0625rem;
    font-weight: 600;
    transition: transform .12s ease-out;
}
.halaman-daftar .butang:active { transform: scale(.96); }
.halaman-daftar .butang:disabled { opacity: .7; }
.halaman-daftar .butang:focus-visible { outline: 3px solid #fff; outline-offset: 2px; }

@media (prefers-reduced-motion: reduce) {
    .halaman-daftar .butang:active { transform: none; }
}
</style>
