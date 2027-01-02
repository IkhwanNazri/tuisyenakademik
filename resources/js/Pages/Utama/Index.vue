<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import HeroUtama from './HeroUtama.vue'
import PilihKelas from './PilihKelas.vue'
import JadualMinggu from './JadualMinggu.vue'
import AppIbuBapa from './AppIbuBapa.vue'
import Ikon from './Ikon.vue'
import ScrollVelocity from '../../Components/VueBits/ScrollVelocity.vue'

const props = defineProps({ sesi: Number, kelas: Array, telefon: String })

const SUBJEK = ['Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Sains']
const PETA = 'https://www.google.com/maps/search/?api=1&query=Pusat+Tuisyen+Akademik+Terbilang+Tanjong+Karang'
const wasap = `https://wa.me/${props.telefon}?text=Infotuisyen`
const telefonTeks = props.telefon.replace(/^60(\d{2})(\d{3,4})(\d{4})$/, '0$1-$2 $3')

const senarai = computed(() => props.kelas.map((k) => ({
    ...k,
    hariTeks: k.hari.join(' & '),
    waktu: k.masa.replace(' - ', ' – '),
    pautan: `/mula?kelas=${encodeURIComponent(k.nama)}`,
})))

// Subjek dikongsi: tekan subjek di hero terus menapis senarai kelas
const subjekDipilih = ref('Semua')

// Pill kaca bertukar daripada cerah ke gelap selepas melepasi hero ungu; menu menanda bahagian yang sedang dilihat
const terapung = ref(false)
const aktif = ref('utama')
const bilaSkrol = () => { terapung.value = window.scrollY > document.querySelector('.hero').offsetHeight - 160 }
let pemerhati
onMounted(() => {
    bilaSkrol()
    window.addEventListener('scroll', bilaSkrol, { passive: true })
    pemerhati = new IntersectionObserver((masuk) => masuk.forEach((m) => { if (m.isIntersecting) aktif.value = m.target.id }), { rootMargin: '-45% 0px -50%' })
    document.querySelectorAll('.utama section[id]').forEach((el) => pemerhati.observe(el))
})
onBeforeUnmount(() => {
    window.removeEventListener('scroll', bilaSkrol)
    pemerhati?.disconnect()
})

const bukaBot = () => document.querySelector('#bot-kelas .bot-buka')?.click()
</script>

<template>
    <div class="utama">
        <a href="#kelas" class="langkau">Terus ke senarai kelas</a>
        <header class="kepala" :class="{ terapung }">
            <div class="pil">
                <a href="#utama" class="jenama"><img :src="'/images/logo-pwa.webp'" width="48" height="48" alt=""><span><small>Pusat Tuisyen</small>Akademik Terbilang</span></a>
                <nav aria-label="Menu utama">
                    <a href="#kelas" :aria-current="aktif === 'kelas' || undefined">Kelas & yuran</a>
                    <a href="#jadual" :aria-current="aktif === 'jadual' || undefined">Jadual</a>
                    <a href="#ibubapa" :aria-current="aktif === 'ibubapa' || undefined">App ibu bapa</a>
                </nav>
                <a href="/login" class="masuk">Log masuk</a>
                <a href="/mula" class="btn penuh">Daftar</a>
            </div>
        </header>

        <main>
            <HeroUtama :sesi="sesi" :subjek="SUBJEK" :yuran="Math.min(...kelas.map((k) => k.yuran))" @pilih="subjekDipilih = $event" />

            <div class="jalur">
                <ScrollVelocity :texts="[SUBJEK.join('   ✦   ') + '   ✦   ']" :velocity="45" :num-copies="6" :velocity-mapping="{ input: [0, 1000], output: [0, 4] }" scroller-class-name="jalur-teks" />
            </div>

            <PilihKelas v-model="subjekDipilih" :kelas="senarai" :subjek="[...SUBJEK, 'Sejarah']" :sesi="sesi" />
            <JadualMinggu :kelas="senarai" :sesi="sesi" />
            <AppIbuBapa />
        </main>

        <footer class="lebar">
            <a :href="PETA" target="_blank" rel="noopener"><Ikon nama="pin" />Tanjong Karang, Selangor</a>
            <a :href="wasap" target="_blank" rel="noopener"><Ikon nama="wasap" />{{ telefonTeks }}</a>
            <small>© {{ sesi }} Pusat Tuisyen Terbilang. Built for Excellence & Digital Native.</small>
        </footer>

        <a :href="wasap" target="_blank" rel="noopener" class="wasap" aria-label="Tanya kami di WhatsApp"><Ikon nama="wasap" /></a>

        <nav class="bawah" aria-label="Menu bawah">
            <a href="#kelas" :aria-current="aktif === 'kelas' || undefined"><Ikon nama="buku" />Kelas</a>
            <a href="#jadual" :aria-current="aktif === 'jadual' || undefined"><Ikon nama="kalendar" />Jadual</a>
            <a href="/mula" class="tengah"><Ikon nama="borang" />Daftar</a>
            <button type="button" aria-haspopup="dialog" @click="bukaBot"><Ikon nama="cari" />Tanya Ai</button>
            <a :href="wasap" target="_blank" rel="noopener"><Ikon nama="wasap" />WhatsApp</a>
        </nav>
    </div>
</template>

<style>
/* Homepage: ungu dan putih sahaja. Semua kelas di bawah .utama supaya tidak menyentuh halaman lain. */
html:has(.utama) { scroll-behavior: smooth; scroll-padding-top: 40px; }
.utama {
    --ungu: #6427C4; --tua: #21093F; --dalam: #3A1180; --lembut: #F4EFFE; --garis: #E6DCFA; --teks: #5C5172;
    --keluar: cubic-bezier(.22, 1, .36, 1);
    font-family: Gabarito, sans-serif; font-size: 17.5px; line-height: 1.5; color: var(--teks); background: #fff; overflow-x: clip; -webkit-font-smoothing: antialiased;
}
.utama :is(h1, h2, h3) { color: var(--tua); font-weight: 700; line-height: 1.1; letter-spacing: -.015em; text-wrap: balance; }
.utama h2 { font-size: clamp(32px, 4.2vw, 52px); }
.utama p { text-wrap: pretty; }
.utama .lebar { width: min(1180px, 100% - 48px); margin-inline: auto; }
.utama .ik { width: 1.25em; height: 1.25em; flex: none; }
.utama .iks { width: 32px; height: 32px; flex: none; }
.utama :focus-visible { outline: 3px solid #A77BF3; outline-offset: 3px; }
.utama .potret { position: relative; overflow: hidden; display: block; }
.utama .potret img { position: absolute; left: 50%; top: 50%; max-width: none; height: auto; }

.utama .btn { position: relative; overflow: hidden; display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 50px; padding: 0 26px; border-radius: 99px; font-weight: 600; white-space: nowrap; transition: transform .15s ease-out, background-color .2s, box-shadow .25s; }
.utama .btn:active { transform: scale(.96); }
.utama .btn .ik { transition: transform .3s var(--keluar); }
.utama .btn:hover .ik { transform: translateX(4px); }
.utama .penuh { background: var(--ungu); color: #fff; box-shadow: 0 10px 24px -8px rgba(100, 39, 196, .6); }
.utama .penuh:hover { background: #5519B0; box-shadow: 0 16px 30px -10px rgba(100, 39, 196, .75); }
.utama .putih { background: #fff; color: var(--ungu); }

.utama .langkau { position: fixed; left: 16px; top: -80px; z-index: 90; background: var(--tua); color: #fff; padding: 12px 18px; border-radius: 12px; }
.utama .langkau:focus { top: 12px; }

.utama .kepala { position: fixed; inset: 18px 0 auto; z-index: 40; pointer-events: none; }
.utama .kepala .pil {
    --k: #fff; pointer-events: auto; position: relative; display: flex; align-items: center; gap: 28px; width: min(1120px, 100% - 40px); height: 72px; margin-inline: auto; padding: 0 11px 0 11px; border-radius: 99px;
    background: linear-gradient(180deg, rgba(255, 255, 255, .26), rgba(255, 255, 255, .1)); -webkit-backdrop-filter: blur(22px) saturate(180%); backdrop-filter: blur(22px) saturate(180%);
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .28), inset 0 1.5px 0 rgba(255, 255, 255, .55), 0 18px 40px -18px rgba(20, 3, 48, .6); color: var(--k); transition: background-color .4s, width .5s var(--keluar), box-shadow .4s;
}
.utama .kepala.terapung .pil { --k: var(--tua); width: min(1000px, 100% - 40px); background-color: rgba(255, 255, 255, .62); box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .8), inset 0 1.5px 0 #fff, 0 0 0 1px rgba(100, 39, 196, .1), 0 18px 40px -18px rgba(58, 17, 128, .45); }
.utama .jenama { display: flex; gap: 11px; align-items: center; margin-right: auto; font-size: 20px; font-weight: 700; line-height: 1; white-space: nowrap; color: var(--k); }
.utama .jenama img { padding: 3px; border-radius: 50%; background: #fff; width: 50px; height: 50px; }
.utama .jenama small { display: block; margin-bottom: 3px; font-size: 14px; font-weight: 500; }
.utama .kepala nav { display: flex; gap: 4px; }
.utama .kepala nav a, .utama .masuk { padding: 9px 15px; border-radius: 99px; font-weight: 500; color: var(--k); white-space: nowrap; transition: background-color .25s, color .3s; }
.utama .kepala :is(nav a, .masuk):hover { background: rgba(255, 255, 255, .18); }
.utama .kepala nav a[aria-current] { background: rgba(100, 39, 196, .13); color: var(--ungu); }
.utama .kepala.terapung :is(nav a, .masuk):hover { background: rgba(100, 39, 196, .13); }
.utama .kepala .masuk { margin-left: -24px; }
.utama .kepala .btn { background: #fff; color: var(--ungu); box-shadow: none; }
.utama .kepala.terapung .btn { background: var(--ungu); color: #fff; }

.utama .jalur { background: #fff; color: var(--ungu); box-shadow: 0 14px 40px -14px rgba(33, 9, 63, .35); position: relative; z-index: 3; margin: -34px -2vw -34px; padding: 17px 0; transform: rotate(-1.4deg); overflow: hidden; }
.utama .jalur-teks { display: flex; white-space: pre; font-size: clamp(22px, 2.6vw, 34px); font-weight: 600; line-height: 1.25; }

.utama footer { display: flex; flex-wrap: wrap; align-items: center; gap: 14px 34px; padding: 44px 0 36px; font-weight: 600; color: var(--tua); }
.utama footer a { display: flex; gap: 9px; align-items: center; min-height: 40px; }
.utama footer a:hover { color: var(--ungu); }
.utama footer small { flex-basis: 100%; font-size: 15px; font-weight: 400; color: var(--teks); }

.utama .wasap { position: fixed; z-index: 45; right: 26px; bottom: 26px; width: 56px; height: 56px; display: grid; place-items: center; border-radius: 50%; background: #14833F; color: #fff; font-size: 24px; box-shadow: 0 12px 26px -10px rgba(10, 70, 32, .8); transition: transform .2s var(--keluar); }
.utama .wasap:hover { transform: scale(1.08); } .utama .wasap:active { transform: scale(.96); }
.utama .bawah { display: none; }

@media (max-width: 980px) { .utama .kepala nav { display: none; } }
@media (max-width: 760px) {
    .utama .kepala .masuk { margin: 0; padding: 9px 4px; }
    .utama { padding-bottom: calc(96px + env(safe-area-inset-bottom)); }
    .utama .lebar { width: calc(100% - 36px); }
    .utama .kepala { top: 10px; } .utama .kepala .pil { width: calc(100% - 24px); height: 62px; gap: 14px; padding: 0 20px 0 9px; }
    .utama .kepala .btn, .utama .wasap { display: none; }
    .utama .jenama { font-size: 18.5px; } .utama .jenama img { width: 44px; height: 44px; }
    .utama .jalur { margin-block: -26px; padding: 13px 0; }
    .utama .bawah { position: fixed; inset: auto 12px calc(12px + env(safe-area-inset-bottom)); z-index: 50; display: grid; grid-template-columns: repeat(5, 1fr); max-width: 480px; margin-inline: auto; padding: 5px 8px; border-radius: 99px; background: linear-gradient(180deg, rgba(255, 255, 255, .8), rgba(255, 255, 255, .62)); -webkit-backdrop-filter: blur(22px) saturate(180%); backdrop-filter: blur(22px) saturate(180%); box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .7), inset 0 1.5px 0 #fff, 0 0 0 1px rgba(100, 39, 196, .1), 0 18px 36px -12px rgba(33, 9, 63, .5); }
    .utama .bawah > * { display: grid; justify-items: center; gap: 2px; padding: 7px 0 6px; border-radius: 99px; font-size: 12.5px; font-weight: 500; color: var(--tua); transition: color .2s, background-color .3s, transform .15s; }
    .utama .bawah > *:active { transform: scale(.94); }
    .utama .bawah .ik { width: 24px; height: 24px; }
    .utama .bawah [aria-current] { color: var(--ungu); background: rgba(100, 39, 196, .13); }
    .utama .bawah .tengah { color: var(--ungu); font-weight: 600; }
    .utama .bawah .tengah .ik { width: 50px; height: 50px; padding: 13px; margin-top: -31px; border-radius: 50%; background: var(--ungu); color: #fff; box-shadow: 0 0 0 4px rgba(255, 255, 255, .85), 0 12px 22px -6px rgba(100, 39, 196, .8); }
}
@media (max-width: 379px) {
    .utama .kepala .pil { gap: 8px; padding-right: 14px; } .utama .kepala .masuk { font-size: 15px; }
    .utama .jenama { gap: 8px; font-size: 15.5px; } .utama .jenama small { font-size: 12.5px; } .utama .jenama img { width: 40px; height: 40px; }
    .utama .bawah { padding-inline: 10px; } .utama .bawah > * { font-size: 11.5px; }
}
@media (prefers-reduced-motion: reduce) {
    html:has(.utama) { scroll-behavior: auto; }
    .utama *, .utama *::before, .utama *::after { animation: none !important; transition-duration: .01ms !important; }
}
@media (prefers-reduced-transparency: reduce) { .utama .kepala .pil { background: #4A1A96; -webkit-backdrop-filter: none; backdrop-filter: none; } .utama :is(.kepala.terapung .pil, .bawah) { background: #fff; -webkit-backdrop-filter: none; backdrop-filter: none; } }
</style>
