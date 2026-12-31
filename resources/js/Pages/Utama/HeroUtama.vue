<script setup>
import { gsap } from 'gsap'
import { onBeforeUnmount, onMounted, ref } from 'vue'
import Ikon from './Ikon.vue'
import SplitText from '../../Components/VueBits/SplitText.vue'
import CountUp from '../../Components/VueBits/CountUp.vue'
import Magnet from '../../Components/VueBits/Magnet.vue'
import Threads from '../../Components/VueBits/Threads.vue'

defineProps({ sesi: Number, yuran: Number, subjek: Array })
defineEmits(['pilih'])

// Kedalaman: setiap lapisan bergerak pada jarak berbeza mengikut tetikus
const hero = ref(null)
let buang = () => {}
onMounted(() => {
    if (!window.matchMedia('(hover: hover) and (prefers-reduced-motion: no-preference)').matches) return
    const lapisan = [...hero.value.querySelectorAll('[data-jarak]')].map((el) => ({
        jarak: Number(el.dataset.jarak),
        x: gsap.quickTo(el, 'x', { duration: .9, ease: 'power3' }),
        y: gsap.quickTo(el, 'y', { duration: .9, ease: 'power3' }),
    }))
    const gerak = (e) => {
        const x = e.clientX / window.innerWidth - .5
        const y = e.clientY / window.innerHeight - .5
        lapisan.forEach((l) => { l.x(x * l.jarak); l.y(y * l.jarak) })
    }
    hero.value.addEventListener('pointermove', gerak)
    buang = () => { hero.value?.removeEventListener('pointermove', gerak); gsap.killTweensOf('[data-jarak]') }
})
onBeforeUnmount(() => buang())
</script>

<template>
    <section id="utama" ref="hero" class="hero">
        <div class="benang"><Threads color="#E3D0FF" :amplitude="1.9" :distance=".8" :line-count="34" :opacity=".75" /></div>
        <div class="lebar isi">
            <div class="kata">
                <h1>
                    <SplitText tag="span" text="Belajar lebih pintar," split-type="words, chars" trigger="load" text-align="left" :delay="22" :duration=".8" root-margin="0px" />
                    <SplitText tag="span" class-name="cerah" text="bukan lebih keras." split-type="words, chars" trigger="load" text-align="left" :delay="22" :duration=".8" root-margin="0px" />
                </h1>
                <p class="masuk-1">Sertai komuniti pelajar cemerlang kami. Dapatkan bimbingan eksklusif dengan teknik pembelajaran abad ke-21.</p>
                <div class="tindakan masuk-2">
                    <Magnet :padding="50" :magnet-strength="5"><a href="/daftar" class="btn putih besar">Daftar sekarang<Ikon nama="kanan" /></a></Magnet>
                    <span class="sesi">Sesi baru Mac {{ sesi }}<b>Yuran dari RM{{ yuran }} sebulan</b></span>
                </div>
                <div class="ramai masuk-3">
                    <span class="potret"><img :src="'/images/utama/graduasi.webp'" alt="" style="width:330px;transform:translate(-8.5%,-57%)"></span>
                    <span class="potret"><img :src="'/images/utama/graduasi.webp'" alt="" style="width:330px;transform:translate(-39%,-69%)"></span>
                    <span class="potret"><img :src="'/images/utama/graduasi.webp'" alt="" style="width:330px;transform:translate(-87%,-60%)"></span>
                    <span><b><CountUp :to="200" suffix="+" :duration="1.6" /> pelajar</b>berjaya pada 2025</span>
                </div>
            </div>

            <div class="pentas">
                <div class="lapis" data-jarak="-18"><div class="cakera" /></div>
                <div class="lapis orang" data-jarak="16"><img :src="'/images/utama/pelajar.webp'" width="503" height="402" alt="Dua pelajar sekolah menengah tersenyum sambil memegang buku"></div>
                <div v-for="(s, i) in subjek" :key="s" class="lapis tembus" :data-jarak="34 + i * 9">
                    <a href="#kelas" class="kaca" :class="`k${i + 1}`" :aria-label="`Lihat kelas ${s}`" @click="$emit('pilih', s)"><Ikon :subjek="s" />{{ s }}</a>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.hero { position: relative; overflow: hidden; color: #EADFFD; background: radial-gradient(58% 80% at 76% 62%, #A062F5, transparent 70%), radial-gradient(50% 70% at 0% 100%, #7A35DC, transparent 70%), linear-gradient(120deg, #2C0B66, #5A20B8 60%, #6427C4); }
.benang { position: absolute; inset: 0; -webkit-mask-image: linear-gradient(90deg, rgba(0, 0, 0, .3), #000 55%); mask-image: linear-gradient(90deg, rgba(0, 0, 0, .3), #000 55%); animation: pudar 1.4s .2s backwards; }
.benang :deep(.threads-container) { position: absolute; inset: 0; width: 100%; height: 100%; }
.isi { position: relative; display: grid; grid-template-columns: 1fr 1.08fr; align-items: end; min-height: clamp(660px, 100svh, 860px); }
.kata { align-self: center; padding: 110px 0 70px; }
h1 { color: #fff !important; font-size: clamp(46px, 6.3vw, 86px) !important; line-height: 1 !important; }
h1 :deep(.split-parent) { display: block !important; padding: .06em 0 .16em; margin-bottom: -.2em; }
h1 :deep(.cerah) { color: #D6BCFF; }
.kata > p { margin: 28px 0; max-width: 25em; font-size: 20px; }
.tindakan { display: flex; flex-wrap: wrap; gap: 22px; align-items: center; }
.besar { min-height: 62px !important; padding: 0 26px 0 32px !important; font-size: 19.5px; box-shadow: 0 18px 36px -12px rgba(20, 3, 48, .7); }
.sesi { font-size: 16px; line-height: 1.3; } .sesi b, .ramai b { display: block; font-size: 19px; color: #fff; }
.ramai { display: flex; align-items: center; gap: 14px; margin-top: 32px; font-size: 16px; line-height: 1.3; }
.ramai .potret { width: 50px; height: 50px; border-radius: 50%; border: 3px solid #fff; background: #C9ADF8; transition: margin .4s var(--keluar); }
.ramai .potret + .potret { margin-left: -29px; }
.ramai:hover .potret + .potret { margin-left: -18px; }

.pentas { position: relative; align-self: stretch; }
.lapis { position: absolute; inset: 0; }
.tembus { pointer-events: none; }
.cakera { position: absolute; left: 50%; bottom: -90px; width: 620px; aspect-ratio: 1; margin-left: -310px; border-radius: 50%; background: linear-gradient(180deg, #D9C2FF, #8F55EE 70%); box-shadow: 0 0 0 46px rgba(255, 255, 255, .09), 0 0 0 100px rgba(255, 255, 255, .05); animation: cakera 1.1s var(--keluar) backwards; }
.orang img { position: absolute; left: 50%; bottom: -14px; width: 740px; margin-left: -385px; max-width: none; height: auto; -webkit-mask-image: linear-gradient(270deg, transparent, #000 9%); mask-image: linear-gradient(270deg, transparent, #000 9%); filter: drop-shadow(0 20px 30px rgba(44, 11, 102, .35)); animation: orang 1s .15s var(--keluar) backwards; }
.kaca { --a: #fff; --b: #D0B2FF; pointer-events: auto; position: absolute; display: flex; gap: 11px; align-items: center; min-height: 60px; padding: 8px 20px 8px 14px; border-radius: 20px; font-size: 17px; font-weight: 600; color: #fff; white-space: nowrap; background: linear-gradient(160deg, rgba(118, 62, 214, .72), rgba(70, 22, 150, .62)); -webkit-backdrop-filter: blur(14px) saturate(160%); backdrop-filter: blur(14px) saturate(160%); box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .3), inset 0 1.5px 0 rgba(255, 255, 255, .5), 0 20px 36px -16px rgba(20, 3, 48, .7); animation: muncul .7s var(--keluar) backwards, terapung 6s 1.5s ease-in-out infinite; transition: scale .3s var(--keluar), background-color .3s; }
.kaca:hover { scale: 1.07; background-color: #6427C4; } .kaca:active { scale: .96; }
.k1 { left: -24px; bottom: 34%; animation-delay: .7s, 1.5s; }
.k2 { left: 4%; top: 19%; animation-delay: .8s, 2.1s; }
.k3 { right: 4%; top: 17%; animation-delay: .9s, 1.2s; }
.k4 { right: -30px; top: 36%; animation-delay: 1s, 2.6s; }
.masuk-1, .masuk-2, .masuk-3 { animation: naik .7s .45s var(--keluar) backwards; }
.masuk-2 { animation-delay: .55s; } .masuk-3 { animation-delay: .65s; }

@keyframes pudar { from { opacity: 0; } }
@keyframes naik { from { opacity: 0; transform: translateY(18px); } }
@keyframes cakera { from { transform: scale(.5); opacity: 0; } }
@keyframes orang { from { transform: translateY(26%); opacity: 0; } }
@keyframes muncul { from { transform: scale(.6); opacity: 0; } }
@keyframes terapung { 50% { transform: translateY(-9px); } }

@media (max-width: 1100px) { .kata > p { max-width: 19em; } .k1 { left: 0; } .cakera { width: 480px; margin-left: -240px; } .orang img { width: 560px; margin-left: -290px; } .k3 { top: 25%; } .k2 { top: 23%; } .k4 { top: 42%; right: -10px; } }
@media (max-width: 980px) { .isi { min-height: 640px; } h1 { font-size: 48px !important; } .cakera { width: 380px; margin-left: -190px; } .orang img { width: 450px; margin-left: -232px; } .kaca { font-size: 15px; min-height: 50px; } }
@media (max-width: 760px) {
    .isi { grid-template-columns: minmax(0, 1fr); min-height: 0; }
    .kata { padding: 104px 0 0; }
    h1 { font-size: clamp(40px, 12.2vw, 56px) !important; }
    .kata > p { margin: 20px 0; font-size: 18px; }
    .tindakan { gap: 16px; flex-wrap: nowrap; } .besar { min-height: 56px !important; padding: 0 16px 0 22px !important; font-size: 17.5px; }
    .sesi { font-size: 14.5px; } .sesi b { font-size: 16px; } .ramai { margin-top: 20px; }
    .pentas { height: min(430px, 108vw); }
    .cakera { width: 330px; margin-left: -165px; bottom: -40px; box-shadow: 0 0 0 26px rgba(255, 255, 255, .09), 0 0 0 58px rgba(255, 255, 255, .05); }
    .orang img { width: min(420px, 106vw); margin-left: max(-218px, -55vw); }
    .kaca { gap: 8px; min-height: 46px; padding: 5px 14px 5px 9px; border-radius: 16px; font-size: 14.5px; } .kaca :deep(.iks) { width: 26px; height: 26px; }
    .k1 { left: -6px; bottom: 25%; } .k2 { left: 0; top: 7%; } .k3 { right: 0; top: 13%; } .k4 { right: -4px; top: auto; bottom: 7%; }
}
</style>
