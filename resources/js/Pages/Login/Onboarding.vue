<script setup>
/**
 * Pengenalan app, sekali sahaja pada telefon ini, sebelum login. Leret atau tekan Seterusnya.
 * Slaid akhir mengeluarkan kotak Allow / Don't allow telefon untuk notification.
 * Susun atur sama dengan login (ungu di atas, lembaran putih di bawah) supaya bersambung.
 */
import { computed, onMounted, ref } from 'vue'
import Ikon from '../../Components/Ikon.vue'
import { usePage } from '@inertiajs/vue3'
import { bolehTanyaIzin, tanyaIzin } from '../../composables/useNotifikasi.js'
import { ikonDuit, ikonJam, ikonTanda } from '../../ikon/biskit.js'

const emit = defineEmits(['siap'])

const pelajar = '/images/pelajar-hero.webp'
const SLAID = [
    { tajuk: 'Semua tentang masa depan anak', isi: 'Jadual, kehadiran dan markah ada dalam satu app.' },
    { tajuk: 'Bayar yuran dari telefon', isi: 'Pilih bulan, bayar guna FPX atau QR, dan simpan resitnya.' },
    { tajuk: 'Jangan terlepas kelas', isi: 'Terima peringatan kelas dan yuran terus di telefon ini.' },
]

const rel = ref(null)
const kini = ref(0)
const akhir = computed(() => kini.value === SLAID.length - 1)
const pergi = (i) => rel.value.scrollTo({ left: i * rel.value.clientWidth, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' })
const leret = () => { kini.value = Math.round(rel.value.scrollLeft / rel.value.clientWidth) }

const keluar = ref(false)
const siap = () => {
    keluar.value = true
    setTimeout(() => emit('siap'), 380)
}
// ---------- Notification ----------
const izin = ref(usePage().props.kunciPush && bolehTanyaIzin() ? 'tanya' : 'tiada') // tanya | tunggu | hidup | tiada
const tanya = computed(() => akhir.value && izin.value !== 'tiada')
const TEKS_IZIN = { tanya: 'Hidupkan notification', tunggu: 'Tekan Allow', hidup: 'Notification hidup' }
const teksUtama = computed(() => (tanya.value ? TEKS_IZIN[izin.value] : akhir.value ? 'Log masuk' : 'Seterusnya'))

const hidupkan = async () => {
    izin.value = 'tunggu'
    const benar = await tanyaIzin().catch(() => false)
    if (!benar) return siap() // Don't allow: terus login, boleh dihidupkan kemudian di Profil
    izin.value = 'hidup'
    setTimeout(siap, 900)
}
const tekanUtama = () => {
    if (tanya.value) return hidupkan()
    return akhir.value ? siap() : pergi(kini.value + 1)
}

const bekas = ref(null)
onMounted(() => bekas.value.focus({ preventScroll: true }))
</script>

<template>
    <section ref="bekas" tabindex="-1" class="onboarding fixed inset-0 z-50 flex flex-col text-white outline-none" :class="keluar && 'keluar'" role="dialog" aria-modal="true" aria-label="Pengenalan app">
        <div ref="rel" class="rel flex min-h-0 flex-1 snap-x snap-mandatory overflow-x-auto overflow-y-hidden" @scroll.passive="leret">
            <!-- 1: pelajar -->
            <div class="slaid" :class="kini === 0 && 'kini'" :aria-hidden="kini !== 0">
                <span class="bulat"></span>
                <img :src="pelajar" alt="" class="naik absolute bottom-0 left-1/2 max-h-[86%] w-[112%] max-w-[560px] -translate-x-1/2 object-contain object-bottom">
            </div>

            <!-- 2: resit -->
            <div class="slaid grid place-items-center" :class="kini === 1 && 'kini'" :aria-hidden="kini !== 1">
                <span class="bulat"></span>
                <div class="resit naik relative w-[74%] max-w-[300px] rounded-t-3xl bg-white px-6 pb-9 pt-6 text-[#241A3D]">
                    <span class="grid size-14 place-items-center rounded-2xl bg-[#FFD02E] text-3xl text-[#3A2600]"><Ikon :ikon="ikonDuit" :tebal="2" /></span>
                    <p class="mt-4 text-[15px]">Yuran Januari</p>
                    <p class="text-[40px] font-bold leading-none tracking-tight">RM 120</p>
                    <p class="cop mt-5 inline-flex items-center gap-1.5 rounded-full bg-[#0B7A4B] px-4 py-1.5 font-semibold text-white"><Ikon :ikon="ikonTanda" :tebal="3" />Dibayar</p>
                </div>
            </div>

            <!-- 3: notification -->
            <div class="slaid grid place-content-center gap-3 px-6" :class="kini === 2 && 'kini'" :aria-hidden="kini !== 2">
                <span class="bulat"></span>
                <div class="notis relative flex w-full max-w-[340px] items-center gap-3.5 rounded-3xl bg-white p-4 text-[#241A3D]" style="--i: 0">
                    <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-[#5B21B6] text-2xl text-white"><Ikon :ikon="ikonJam" :tebal="2" /></span>
                    <p class="leading-snug"><b class="block font-semibold">Kelas esok, 8.00pm</b>Bab 5: Sistem pernafasan</p>
                </div>
                <div class="notis relative flex w-full max-w-[340px] items-center gap-3.5 rounded-3xl bg-white p-4 text-[#241A3D]" style="--i: 1">
                    <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-[#FFD02E] text-2xl text-[#3A2600]"><Ikon :ikon="ikonDuit" :tebal="2" /></span>
                    <p class="leading-snug"><b class="block font-semibold">Yuran Januari</b>Baki RM 60. Tekan untuk bayar.</p>
                </div>
            </div>
        </div>

        <div class="relative z-10 -mt-7 shrink-0 rounded-t-[30px] bg-white px-5 pb-[max(env(safe-area-inset-bottom),10px)] pt-8 text-[#241A3D] dark:bg-[#151320] dark:text-[#EEEBFA]">
            <div class="mx-auto max-w-[420px]">
                <div :key="kini" class="tukar min-h-[132px]" aria-live="polite">
                    <h1 class="text-balance text-[30px] font-bold leading-[1.15] tracking-tight">{{ SLAID[kini].tajuk }}</h1>
                    <p class="mt-3 text-pretty text-[17px] leading-relaxed text-[#4F4768] dark:text-[#C9C4DE]">{{ SLAID[kini].isi }}</p>
                </div>
                <div class="mt-3 flex" role="group" aria-label="Pilih halaman">
                    <button v-for="(s, i) in SLAID" :key="i" type="button" class="titik grid h-11 place-items-center px-1" :aria-label="`Halaman ${i + 1}`" :aria-current="i === kini" @click="pergi(i)"><span :class="i === kini ? 'w-8 bg-[#5B21B6] dark:bg-violet-400' : 'w-2.5 bg-[#CDBEF0] dark:bg-white/25'"></span></button>
                </div>
                <button type="button" class="utama mt-2 h-[60px] w-full rounded-full flex items-center justify-center gap-2 text-lg font-semibold text-white" :class="izin === 'hidup' && akhir ? 'bg-[#0B7A4B]' : 'bg-[#5B21B6]'" :disabled="tanya && izin !== 'tanya'" aria-live="polite" @click="tekanUtama"><Ikon v-if="izin === 'hidup' && akhir" :ikon="ikonTanda" :tebal="3" />{{ teksUtama }}</button>
                <button type="button" class="mt-1 h-12 w-full rounded-full font-semibold text-[#5B21B6] dark:text-violet-300" :class="((akhir && !tanya) || izin === 'hidup') && 'invisible'" @click="siap">{{ akhir ? 'Nanti dulu' : 'Langkau' }}</button>
            </div>
        </div>
    </section>
</template>

<style scoped>
.onboarding { background: radial-gradient(120% 70% at 85% 5%, #7E3FD6 0%, transparent 60%), linear-gradient(160deg, #5B1FA8, #3B0F80); transition: transform .38s cubic-bezier(.5, 0, .2, 1), opacity .38s; }
.keluar { transform: translateX(-30%); opacity: 0; }
.rel { scrollbar-width: none; }
.rel::-webkit-scrollbar { display: none; }
.slaid { position: relative; flex: 0 0 100%; overflow: hidden; scroll-snap-align: start; scroll-snap-stop: always; padding-top: max(env(safe-area-inset-top), 24px); padding-bottom: 28px; }
.bulat { position: absolute; left: 50%; top: 54%; width: 118%; aspect-ratio: 1; border-radius: 50%; background: rgba(255, 255, 255, .08); translate: -50% -50%; }
.resit { box-shadow: 0 30px 50px -24px rgba(20, 0, 60, .8); -webkit-mask: conic-gradient(from -45deg at bottom, #0000, #000 1deg 89deg, #0000 90deg) 50% / 20px 100%; mask: conic-gradient(from -45deg at bottom, #0000, #000 1deg 89deg, #0000 90deg) 50% / 20px 100%; }
.notis { box-shadow: 0 20px 36px -20px rgba(20, 0, 60, .8); }

/* Setiap slaid bergerak bila ia dibuka */
.kini .naik { animation: naik .6s cubic-bezier(.25, 1.2, .4, 1) backwards; }
.kini .cop { animation: cop .35s .5s cubic-bezier(.3, 1.6, .5, 1) backwards; }
.kini .notis { animation: jatuh .5s calc(.15s + var(--i) * .22s) cubic-bezier(.25, 1.25, .4, 1) backwards; }
.tukar { animation: tukar .35s cubic-bezier(.2, .9, .3, 1); }
.titik span { display: block; height: 10px; border-radius: 99px; transition: width .25s cubic-bezier(.2, .9, .3, 1), background-color .2s; }
.utama { box-shadow: 0 12px 24px -12px rgba(91, 33, 182, .75); transition: transform .12s ease, background-color .2s; }
.utama:active { transform: scale(.97); }
button:focus-visible { outline: 3px solid #A78BFA; outline-offset: 2px; border-radius: 99px; }
@keyframes naik { from { opacity: 0; margin-bottom: -60px; } }
@keyframes cop { from { opacity: 0; transform: scale(1.8) rotate(-12deg); } }
@keyframes jatuh { from { opacity: 0; transform: translateY(-46px) scale(.94); } }
@keyframes tukar { from { opacity: 0; transform: translateX(24px); } }
@media (max-height: 640px) { .tukar { min-height: 112px; } .tukar h1 { font-size: 25px; } .tukar p { margin-top: 6px; font-size: 16px; line-height: 1.45; } }
@media (prefers-reduced-motion: reduce) { .kini .naik, .kini .cop, .kini .notis, .tukar { animation: none; } .onboarding { transition: none; } }
</style>
