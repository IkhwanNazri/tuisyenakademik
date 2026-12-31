<script setup>
/**
 * Login semua role. Data: AuthController@showLogin
 * Ibu bapa guna No. IC anak (papan nombor). Guru dan admin tukar ke email; pilihan itu diingat pada peranti.
 * Telefon: gambar di atas, borang melekat di bawah supaya medan dan butang dalam jangkauan ibu jari.
 * Desktop: panel ungu di kiri, borang di kanan.
 *
 * Gerakan: pelajar tunduk bila password ditaip dan muncul semula selepas itu;
 * di desktop gambar ikut tetikus; borang bergegar bila password salah.
 */
import { computed, nextTick, onBeforeUnmount, ref } from 'vue'
import { Head, useForm, usePage } from '@inertiajs/vue3'
import Ikon from '../../Components/Ikon.vue'
import Onboarding from './Onboarding.vue'
import { ikonBintang, ikonBukuBuka, ikonHuruf, ikonKira, ikonSains } from '../../ikon/biskit.js'

defineProps({ mesejStatus: { type: String, default: null } }) // contoh: selepas tukar password

const logo = '/images/logo-pwa.webp'
const pelajar = '/images/pelajar-hero.webp'
const HIASAN = [
    { ikon: ikonKira, kelas: 'left-[8%] top-[58%] text-[30px] lg:left-[9%] lg:top-[62%] lg:text-[52px]', jauh: 26 },
    { ikon: ikonSains, kelas: 'left-[30%] top-[74%] text-[26px] lg:left-[14%] lg:top-[82%] lg:text-[44px]', jauh: 14 },
    { ikon: ikonBintang, kelas: 'right-[8%] top-[14%] text-[28px] lg:right-[10%] lg:top-[34%] lg:text-[48px]', warna: 'text-[#FFD84D]', jauh: 34 },
    { ikon: ikonHuruf, kelas: 'right-[34%] top-[20%] text-[24px] lg:right-[26%] lg:top-[12%] lg:text-[44px]', jauh: 18 },
    { ikon: ikonBukuBuka, kelas: 'left-[12%] top-[84%] hidden text-[40px] lg:left-[26%] lg:top-[70%] lg:block', jauh: 22 },
]

// ---------- Pengenalan: telefon sahaja, sekali sahaja ----------
const KENAL = 'onboarding-siap'
const kenal = ref(window.innerWidth < 1024 && !localStorage.getItem(KENAL))
const siapKenal = () => {
    localStorage.setItem(KENAL, '1')
    kenal.value = false
}

const form = useForm({ ic: '', email: '', password: '', remember: false })

// ---------- Cara login: 'ic' (ibu bapa) atau 'email' (guru, admin) ----------
const CARA = 'cara-login'
const cara = ref(localStorage.getItem(CARA) === 'email' ? 'email' : 'ic')
const MEDAN_CARA = {
    ic: { label: 'No. IC anak', tukar: 'Guru atau admin? Guna email', atribut: { type: 'text', inputmode: 'numeric', maxlength: 14 } },
    email: { label: 'Email', tukar: 'Ibu bapa? Guna No. IC anak', atribut: { type: 'email', inputmode: 'email' } },
}
const medanCara = computed(() => MEDAN_CARA[cara.value])
const inputCara = ref(null)
const tukarCara = async () => {
    cara.value = cara.value === 'ic' ? 'email' : 'ic'
    localStorage.setItem(CARA, cara.value)
    form.clearErrors()
    await nextTick()
    inputCara.value?.focus()
}

const nampak = ref(false)
const flash = computed(() => usePage().props.flash ?? {})

// ---------- Gerakan ----------
const taipPassword = ref(false)
const tunduk = computed(() => taipPassword.value && !nampak.value) // password ditunjuk = pelajar boleh tengok
const gegar = ref(false)

const tetikus = ref({ x: 0, y: 0 }) // -1 hingga 1 dari tengah skrin
const gerak = (e) => {
    if (e.pointerType !== 'mouse') return
    tetikus.value = { x: (e.clientX / window.innerWidth) * 2 - 1, y: (e.clientY / window.innerHeight) * 2 - 1 }
}

// ---------- Hantar ----------
const peringkat = ref('sedia') // sedia | semak | masuk
const TEKS = { sedia: 'Log masuk', semak: 'Menyemak...', masuk: 'Berjaya' }
const inputPassword = ref(null)
let pemasa

const gagal = () => {
    peringkat.value = 'sedia'
    gegar.value = true
    if (form.errors[cara.value]) return inputCara.value?.focus() // password tidak salah: jangan buang
    form.reset('password')
    inputPassword.value?.focus()
}

// Hantar satu sahaja: ic atau email
const hantar = () => form.transform(({ ic, email, ...lain }) => ({ ...lain, ...(cara.value === 'ic' ? { ic } : { email }) })).post('/login', {
    preserveScroll: true,
    onStart: () => { peringkat.value = 'semak' },
    onError: gagal,
    onSuccess: gagal, // kembali ke halaman ini = IC, email atau password salah
    onFinish: () => {
        // Login berjaya membuka halaman lain terus, tanpa onSuccess
        if (peringkat.value !== 'semak') return
        peringkat.value = 'masuk'
        pemasa = setTimeout(() => { peringkat.value = 'sedia' }, 8000) // talian putus: butang boleh ditekan semula
    },
    onNetworkError: () => { peringkat.value = 'sedia' },
})
onBeforeUnmount(() => clearTimeout(pemasa))

const MEDAN = 'medan peer h-[60px] w-full rounded-2xl border-2 bg-[#F5F1FD] px-4 pb-1 pt-6 text-base text-[#241A3D] outline-none placeholder:text-transparent focus:border-[#5B21B6] focus:bg-white focus:ring-4 focus:ring-[#5B21B6]/15 dark:bg-white/5 dark:text-white dark:focus:border-violet-400 dark:focus:bg-white/10'
const LABEL = 'label pointer-events-none absolute left-[18px] top-[19px] origin-left text-base text-[#625A7D] peer-focus:text-[#5B21B6] dark:text-[#B9B4CF] dark:peer-focus:text-violet-300'
const sempadan = (ralat) => (ralat ? 'border-[#C4183C]' : 'border-transparent')
</script>

<template>
    <Head title="Log masuk" />

    <Onboarding v-if="kenal" @siap="siapKenal" />

    <div :inert="kenal" class="flex min-h-[100dvh] flex-col bg-white text-[#241A3D] dark:bg-[#151320] dark:text-[#EEEBFA] lg:grid lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)]" :style="{ '--x': tetikus.x, '--y': tetikus.y }" @pointermove="gerak">
        <!-- Kepala (telefon) / panel kiri (desktop) -->
        <header class="ungu relative isolate min-h-[230px] flex-1 overflow-hidden px-5 pt-[max(env(safe-area-inset-top),18px)] text-white lg:p-12">
            <span v-for="(h, i) in HIASAN" :key="i" class="hiasan absolute" :class="[h.kelas, h.warna ?? 'text-white/60']" :style="{ '--jauh': `${h.jauh}px`, '--i': i }" aria-hidden="true"><Ikon :ikon="h.ikon" /></span>

            <a href="/" class="masuk relative z-10 flex w-fit items-center gap-3">
                <img :src="logo" alt="" class="h-11 brightness-0 invert lg:h-16">
                <span class="text-sm leading-tight lg:text-lg">Pusat Tuisyen<br><span class="text-base font-semibold lg:text-xl">Akademik Terbilang</span></span>
            </a>
            <p class="slogan masuk relative z-10 mt-5 max-w-[48%] text-[26px] font-bold leading-[1.15] tracking-tight lg:mt-14 lg:max-w-lg lg:text-5xl lg:leading-[1.1]" style="--i: 1">
                Semua urusan kelas <span class="text-[#FFD84D]">di satu tempat</span>
            </p>
            <p class="masuk relative z-10 mt-5 hidden max-w-md text-pretty text-lg text-white/90 lg:block" style="--i: 2">Yuran, jadual, kehadiran dan markah anak anda.</p>

            <div class="tunduk absolute -right-5 bottom-0 w-[64%] max-w-[330px] lg:right-0 lg:w-[78%] lg:max-w-[720px]" :class="tunduk && 'sorok'">
                <img :src="pelajar" alt="" class="pelajar w-full">
            </div>
        </header>

        <main class="lembaran relative z-10 -mt-7 shrink-0 bg-white px-5 pb-[max(env(safe-area-inset-bottom),20px)] pt-7 dark:bg-[#151320] sm:px-10 lg:mt-0 lg:flex lg:flex-col lg:justify-center lg:py-12">
            <div class="mx-auto w-full max-w-[420px]" :class="gegar && 'gegar'" @animationend.self="gegar = false">
                <h1 class="masuk text-[32px] font-bold leading-tight tracking-tight lg:text-[40px]" style="--i: 2">Log masuk</h1>

                <p v-if="flash.error" role="alert" class="mt-4 rounded-2xl bg-[#FDE8EC] px-4 py-3 text-[#8E1B32] dark:bg-rose-500/15 dark:text-rose-200">{{ flash.error }}</p>
                <p v-if="flash.success || mesejStatus" role="status" class="mt-4 rounded-2xl bg-[#DDF6E8] px-4 py-3 text-[#0B5637] dark:bg-emerald-500/15 dark:text-emerald-200">{{ flash.success || mesejStatus }}</p>

                <form class="mt-5" @submit.prevent="hantar">
                    <div class="masuk" style="--i: 3">
                        <div class="relative">
                            <input :id="cara" :key="cara" ref="inputCara" v-model="form[cara]" v-bind="medanCara.atribut" :name="cara" required autocomplete="username" :placeholder="medanCara.label" :class="[MEDAN, sempadan(form.errors[cara])]">
                            <label :for="cara" :class="LABEL">{{ medanCara.label }}</label>
                        </div>
                        <p v-if="form.errors[cara]" role="alert" class="mt-1.5 text-sm text-[#B3243F] dark:text-rose-300">{{ form.errors[cara] }}</p>
                    </div>

                    <div class="masuk mt-3" style="--i: 4">
                        <div class="relative">
                            <input
                                id="password" ref="inputPassword" v-model="form.password" :type="nampak ? 'text' : 'password'" name="password" required autocomplete="current-password" placeholder="Password"
                                class="!pr-24" :class="[MEDAN, sempadan(form.errors.password)]" @focus="taipPassword = true" @blur="taipPassword = false"
                            >
                            <label for="password" :class="LABEL">Password</label>
                            <!-- mousedown.prevent: kekalkan fokus (dan papan kekunci) pada password -->
                            <button type="button" class="absolute inset-y-1.5 right-1.5 rounded-xl px-4 text-sm font-semibold text-[#5B21B6] dark:text-violet-300" :aria-label="nampak ? 'Sorok password' : 'Tunjuk password'" @mousedown.prevent @click="nampak = !nampak">{{ nampak ? 'Sorok' : 'Tunjuk' }}</button>
                        </div>
                        <p v-if="form.errors.password" role="alert" class="mt-1.5 text-sm text-[#B3243F] dark:text-rose-300">{{ form.errors.password }}</p>
                    </div>

                    <div class="masuk mt-1.5 flex items-center justify-between text-sm" style="--i: 5">
                        <label class="flex min-h-12 cursor-pointer items-center gap-2.5 pr-3">
                            <input v-model="form.remember" type="checkbox" class="size-5 rounded-md border-[#8E7CBD] text-[#5B21B6] focus:ring-[#A78BFA] dark:bg-white/10">
                            Ingat saya
                        </label>
                        <a href="/admin/password-reset/request" class="flex min-h-12 items-center pl-3 font-medium text-[#5B21B6] hover:underline dark:text-violet-300">Lupa password?</a>
                    </div>

                    <div class="masuk mt-2" style="--i: 6">
                        <button type="submit" :disabled="peringkat !== 'sedia'" class="utama flex h-[60px] w-full items-center justify-center gap-3 rounded-full text-lg font-semibold text-white" :class="peringkat === 'masuk' ? 'bg-[#0B7A4B]' : 'bg-[#5B21B6] hover:bg-[#4C1597]'" aria-live="polite">
                            <span v-if="peringkat === 'semak'" class="pusing size-5 rounded-full border-[3px] border-white/35 border-t-white" aria-hidden="true" />
                            <svg v-if="peringkat === 'masuk'" class="tanda size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5" pathLength="1" /></svg>
                            {{ TEKS[peringkat] }}
                        </button>
                    </div>
                </form>

                <a href="/daftar" class="masuk kedua mt-3 flex h-[52px] w-full items-center justify-center rounded-full font-semibold text-[#5B21B6] ring-1 ring-inset ring-[#CDBEF0] hover:bg-[#F5F1FD] dark:text-violet-300 dark:ring-white/20 dark:hover:bg-white/5" style="--i: 7">Daftar pelajar baru</a>
                <button type="button" class="masuk mx-auto mt-1 flex min-h-12 items-center px-4 text-sm font-medium text-[#625A7D] hover:underline dark:text-[#B9B4CF]" style="--i: 8" @click="tukarCara">{{ medanCara.tukar }}</button>
            </div>
        </main>
    </div>
</template>

<style scoped>
.ungu { background: radial-gradient(120% 90% at 85% 10%, #7E3FD6 0%, transparent 60%), linear-gradient(160deg, #5B1FA8, #3B0F80); }
.ungu::before { content: ''; position: absolute; z-index: -1; right: -18%; bottom: -38%; width: 85%; aspect-ratio: 1; border-radius: 50%; background: rgba(255, 255, 255, .07); }
.lembaran { border-radius: 30px 30px 0 0; animation: lembaran-naik .55s cubic-bezier(.2, .9, .3, 1) backwards; }

/* Muncul satu demi satu ikut --i */
.masuk { animation: masuk .5s cubic-bezier(.2, .9, .3, 1) backwards; animation-delay: calc(var(--i, 0) * 55ms); }

/* Pelajar: pembalut untuk tunduk, gambar untuk ikut tetikus */
.tunduk { transition: transform .5s cubic-bezier(.3, 1.3, .5, 1); }
.tunduk.sorok { transform: translateY(62%); }
.pelajar { translate: calc(var(--x) * -10px) calc(var(--y) * -4px); transition: translate .4s ease-out; animation: pelajar-naik .75s .1s cubic-bezier(.25, 1.25, .4, 1) backwards; }
.hiasan { translate: calc(var(--x) * var(--jauh)) calc(var(--y) * var(--jauh)); transition: translate .6s ease-out; animation: muncul .5s calc(.4s + var(--i) * 90ms) cubic-bezier(.3, 1.6, .5, 1) backwards; }

/* Label duduk dalam medan, naik ke atas bila diisi */
.medan { transition: border-color .15s ease, background-color .15s ease, box-shadow .15s ease; }
.label { transition: transform .18s cubic-bezier(.2, .9, .3, 1), color .15s ease; }
.medan:focus + .label, .medan:not(:placeholder-shown) + .label { transform: translateY(-11px) scale(.8); font-weight: 600; }
.medan:-webkit-autofill + .label { transform: translateY(-11px) scale(.8); font-weight: 600; }

.utama { box-shadow: 0 12px 24px -12px rgba(91, 33, 182, .75); transition: transform .12s ease, background-color .2s ease; }
.utama:active, .kedua:active { transform: scale(.97); }
.kedua { transition: transform .12s ease, background-color .15s ease; }
.pusing { animation: pusing .7s linear infinite; }
.tanda path { stroke-dasharray: 1; animation: lukis .3s ease-out backwards; }
.gegar { animation: gegar .4s ease; }
a:focus-visible, button:focus-visible { outline: 3px solid #A78BFA; outline-offset: 2px; }

@keyframes masuk { from { opacity: 0; transform: translateY(18px); } }
@keyframes lembaran-naik { from { transform: translateY(90px); } }
@keyframes pelajar-naik { from { transform: translateY(70%); } }
@keyframes muncul { from { opacity: 0; transform: scale(.4) rotate(-25deg); } }
@keyframes pusing { to { transform: rotate(1turn); } }
@keyframes lukis { from { stroke-dashoffset: 1; } }
@keyframes gegar { 20% { transform: translateX(-9px); } 40% { transform: translateX(8px); } 60% { transform: translateX(-5px); } 80% { transform: translateX(3px); } }
/* Telefon pendek: ruang untuk borang dahulu */
@media (max-width: 1023px) and (max-height: 720px) {
    .hiasan { display: none; }
    .slogan { margin-top: 12px; font-size: 22px; }
}
@media (min-width: 1024px) { .lembaran { border-radius: 0; animation: none; } }
@media (prefers-reduced-motion: reduce) {
    .lembaran, .masuk, .pelajar, .hiasan, .gegar, .tanda path { animation: none; }
    .tunduk, .pelajar, .hiasan, .label { transition: none; }
    .tunduk.sorok { transform: none; }
    .pelajar, .hiasan { translate: none; }
}
</style>
