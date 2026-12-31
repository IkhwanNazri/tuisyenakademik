<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import Ikon from './Ikon.vue'
import AnimatedContent from '../../Components/VueBits/AnimatedContent.vue'
import RubberSegment from '../../Components/VueBits/RubberSegment.vue'

const props = defineProps({ kelas: Array, sesi: Number })

const MINGGU = ['Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat', 'Sabtu']
const hariIni = MINGGU[new Date().getDay() - 1] // Ahad tiada kelas
const hari = ref(hariIni ?? 'Isnin')

// Kelas pagi dahulu, kemudian malam
const mula = (k) => {
    const [, jam, minit, ampm] = k.masa.match(/(\d+)\.(\d+)(am|pm)/)
    return (Number(jam) % 12 + (ampm === 'pm' ? 12 : 0)) * 60 + Number(minit)
}
const minggu = computed(() => MINGGU.map((nama) => {
    const slot = props.kelas.filter((k) => k.hari.includes(nama)).sort((a, b) => mula(a) - mula(b))
    // Hari dengan satu kelas ada ruang untuk gambar pelajar yang sebaya
    return { nama, slot, gambar: slot.length > 1 ? null : slot[0]?.nama.startsWith('Tingkatan') ? 'pelajar' : 'graduasi' }
}))
// Kad hari yang tertutup: seorang pelajar setiap hari. [fail, lebar px, muka x%, muka y%, kedudukan muka px]
const WAJAH = [['graduasi', 640, 11, 58, 235], ['graduasi', 780, 39.1, 72, 275], ['pelajar', 490, 43, 26, 235], ['graduasi', 640, 65.6, 48, 215], ['graduasi', 640, 87.1, 59, 235]]
const rapat = (nama) => nama.replace(/(\d) & (\d)/, '$1\u00a0&\u00a0$2')
const waktuMula = (k) => k.waktu.split(' – ')[0]

// Nama hari pendek di telefon
const kecil = ref(false)
let media
const semak = () => { kecil.value = media.matches }
onMounted(() => { media = window.matchMedia('(max-width: 620px)'); semak(); media.addEventListener('change', semak) })
onBeforeUnmount(() => media?.removeEventListener('change', semak))
const butang = computed(() => MINGGU.map((h) => ({ value: h, label: kecil.value ? h.slice(0, 3) : h })))
</script>

<template>
    <section id="jadual" class="lebar jadual">
        <AnimatedContent :distance="40" class-name="tajuk">
            <h2>Jadual tuisyen {{ sesi }}</h2>
            <p>Pilih hari untuk lihat kelas, kemudian tekan kelas untuk daftar.</p>
        </AnimatedContent>
        <RubberSegment :key="String(kecil)" :items="butang" :value="hari" size="lg" :radius="26" :inset="5" track-color="#EADFFF" thumb-color="#6427C4" text-color="#21093F" active-text-color="#ffffff" class-name="segmen" aria-label="Hari" @change="hari = $event" />
        <AnimatedContent :distance="70" :duration="1">
            <div class="minggu">
                <div v-for="(m, i) in minggu" :key="m.nama" class="hari" :class="{ buka: m.nama === hari }" :style="{ '--t': `${i * 20}%` }">
                    <button type="button" :aria-expanded="m.nama === hari" @click="hari = m.nama"><b>{{ m.nama }}</b><em v-if="m.nama === hariIni">Hari ini</em><span v-else>{{ m.slot.length }} kelas</span></button>
                    <ul v-if="m.nama === hari" class="penuh-senarai">
                        <li v-for="(k, n) in m.slot" :key="k.nama" :style="{ '--i': n }">
                            <a :href="k.pautan"><span><b>{{ k.nama }}</b>{{ k.waktu }}</span><Ikon nama="kanan" /></a>
                        </li>
                    </ul>
                    <ul v-else class="ringkas" aria-hidden="true"><li v-for="k in m.slot" :key="k.nama"><b>{{ rapat(k.nama) }}</b>{{ waktuMula(k) }}</li></ul>
                    <span v-if="m.nama !== hari && WAJAH[i]" class="wajah"><img :src="`/images/utama/${WAJAH[i][0]}.webp`" alt="" loading="lazy" :style="{ width: `${WAJAH[i][1]}px`, top: `${WAJAH[i][4]}px`, transform: `translate(-${WAJAH[i][2]}%, -${WAJAH[i][3]}%)` }"></span>
                    <img v-if="m.nama === hari && m.gambar" :src="`/images/utama/${m.gambar}.webp`" :class="m.gambar" alt="">
                </div>
            </div>
        </AnimatedContent>
    </section>
</template>

<style scoped>
.jadual { padding-top: 104px; padding-bottom: 116px; }
.jadual :deep(.tajuk) { margin-bottom: 34px; } .jadual :deep(.tajuk) p { margin-top: 8px; font-size: 19px; }
.jadual :deep(.segmen) { display: none; font-weight: 600; }
.minggu { display: flex; gap: 12px; height: 480px; }
.hari { position: relative; flex: 1 1 0; min-width: 0; display: flex; flex-direction: column; overflow: hidden; border-radius: 28px; background: color-mix(in srgb, #C6A6FA var(--t), #EFE6FF); transition: flex-grow .6s var(--keluar), translate .35s var(--keluar); }
.hari.buka { flex-grow: 3.1; background: radial-gradient(90% 60% at 50% 100%, #A565F7, transparent), linear-gradient(160deg, #3A1180, #6427C4); }
.hari > button { position: relative; z-index: 2; display: block; width: 100%; padding: 22px 16px 14px; text-align: left; font-size: 15.5px; line-height: 1.3; color: #4B3E63; }
.hari > button::after { content: ''; position: absolute; inset: 0 0 auto; height: 480px; border-radius: 28px; }
.hari > button:focus-visible { outline: none; } .hari > button:focus-visible::after { outline: 3px solid #A77BF3; outline-offset: -4px; }
.hari > button b { display: block; font-size: 23px; line-height: 1.15; color: var(--tua); }
.hari em { display: inline-block; margin-top: 3px; padding: 2px 10px; border-radius: 99px; background: var(--ungu); color: #fff; font-style: normal; font-weight: 600; font-size: 14px; }
.buka > button { padding: 24px 24px 16px; font-size: 17px; color: #E9DDFD; } .buka > button::after { display: none; }
.buka > button b { font-size: 38px; color: #fff; } .buka em { background: #fff; color: var(--ungu); }
@media (hover: hover) { .hari:not(.buka):hover { translate: 0 -8px; } }
.wajah { position: absolute; inset: 0; -webkit-mask-image: linear-gradient(transparent var(--dari, 82px), #000 calc(var(--dari, 82px) + 50px)); mask-image: linear-gradient(transparent var(--dari, 82px), #000 calc(var(--dari, 82px) + 50px)); pointer-events: none; transition: scale .6s var(--keluar); transform-origin: 50% 60%; animation: pudar .5s .15s backwards; }
.wajah img { position: absolute; left: 50%; max-width: none; height: auto; }
.hari:nth-child(2) .wajah { --dari: 128px; } /* sorok muka separuh di belakang */
.hari:hover .wajah { scale: 1.06; }
@keyframes pudar { from { opacity: 0; } }
.ringkas { position: relative; z-index: 1; display: grid; gap: 8px; margin-top: auto; padding: 10px; }
.ringkas li { padding: 10px 11px; border-radius: 18px; background: rgba(255, 255, 255, .93); font-size: 14.5px; line-height: 1.3; color: #4B3E63; }
.ringkas b { display: block; font-size: 15.5px; color: var(--tua); }
.penuh-senarai { position: relative; z-index: 2; display: grid; gap: 9px; padding: 0 16px 16px; }
.penuh-senarai li { animation: slot .5s calc(.12s + var(--i) * 60ms) var(--keluar) backwards; }
.penuh-senarai a { display: flex; justify-content: space-between; align-items: center; gap: 12px; min-height: 76px; padding: 10px 18px; border-radius: 20px; background: #fff; font-size: 16px; line-height: 1.3; color: var(--teks); white-space: nowrap; transition: background-color .25s, transform .15s; }
.penuh-senarai b { display: block; font-size: 20px; color: var(--tua); }
.penuh-senarai .ik { color: var(--ungu); transition: transform .3s var(--keluar); }
.penuh-senarai a:hover { background: #F1E8FF; } .penuh-senarai a:hover .ik { transform: translateX(5px); } .penuh-senarai a:active { transform: scale(.98); }
.hari > img { position: absolute; left: 50%; bottom: -6px; max-width: none; height: auto; pointer-events: none; animation: bangun .7s .12s var(--keluar) backwards; }
.hari > img.pelajar { width: 372px; margin-left: -190px; -webkit-mask-image: linear-gradient(270deg, transparent, #000 8%); mask-image: linear-gradient(270deg, transparent, #000 8%); }
.hari > img.graduasi { width: 440px; margin-left: -220px; bottom: -128px; }
@media (min-width: 500px) and (max-width: 980px) { .hari > img.graduasi { -webkit-mask-image: linear-gradient(90deg, transparent, #000 9% 91%, transparent); mask-image: linear-gradient(90deg, transparent, #000 9% 91%, transparent); } }
@keyframes slot { from { opacity: 0; transform: translateY(22px); } }
@keyframes bangun { from { opacity: 0; transform: translateY(40%); } }

@media (max-width: 980px) {
    .jadual { padding-top: 76px; padding-bottom: 76px; }
    .jadual :deep(.tajuk) { margin-bottom: 20px; } .jadual :deep(.tajuk) p { font-size: 17.5px; }
    .jadual :deep(.segmen) { display: grid; --rs-pad: 4px !important; --rs-min: 0px !important; --rs-font: 16px !important; --rs-h: 54px !important; }
    .minggu { height: 474px; margin-top: 14px; } .hari:not(.buka) { display: none; }
}
</style>
