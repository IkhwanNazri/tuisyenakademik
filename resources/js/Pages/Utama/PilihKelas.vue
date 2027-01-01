<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import Ikon from './Ikon.vue'
import AnimatedContent from '../../Components/VueBits/AnimatedContent.vue'
import CountUp from '../../Components/VueBits/CountUp.vue'
import SpotlightCard from '../../Components/VueBits/SpotlightCard.vue'

const props = defineProps({ kelas: Array, subjek: Array, sesi: Number })

// Potongan gambar setiap kad: [fail, lebar px, tengah x%, tengah y%, latar]
const GAMBAR = [
    ['graduasi', 650, 22.6, 64, '#A878F0'], ['graduasi', 650, 40, 67, '#7B3FE0'], ['graduasi', 650, 77, 65, '#C3A2F7'],
    ['pelajar', 535, 45, 25, '#8A4FEA'], ['pelajar', 535, 65, 40, '#5A24B0'], ['pelajar', 410, 50, 31, '#9D68EE'],
]

const pilihan = ['Semua', ...props.subjek]
const dipilih = defineModel({ default: 'Semua' })
const bilangan = (s) => props.kelas.filter((k) => s === 'Semua' || k.subjek.includes(s)).length
const papar = computed(() => props.kelas
    .map((k, i) => ({ ...k, gambar: GAMBAR[i % GAMBAR.length] }))
    .filter((k) => dipilih.value === 'Semua' || k.subjek.includes(dipilih.value)))

const yuranMula = computed(() => Math.min(...papar.value.map((k) => k.yuran)))

const rel = ref(null)
const kemajuan = ref({ lebar: 1, kiri: 0 })
const ukur = () => {
    const el = rel.value
    if (!el) return
    kemajuan.value = { lebar: Math.min(1, el.clientWidth / el.scrollWidth), kiri: el.scrollLeft / el.scrollWidth }
}
watch(dipilih, async () => {
    await nextTick()
    rel.value.scrollLeft = 0
    requestAnimationFrame(() => { rel.value.scrollLeft = 0; ukur() })
    setTimeout(ukur, 450)
})
const gerak = (arah) => rel.value.scrollBy({ left: arah * 312, behavior: 'smooth' })

// Kad yang ditapis keluar kekal di tempatnya semasa pudar, supaya kad lain boleh meluncur masuk
const kunci = (el) => { el.style.left = `${el.offsetLeft}px`; el.style.top = `${el.offsetTop}px` }

let pemerhati
onMounted(() => { pemerhati = new ResizeObserver(ukur); pemerhati.observe(rel.value) })
onBeforeUnmount(() => pemerhati?.disconnect())
</script>

<template>
    <section id="kelas" class="menu"><div class="lebar">
        <AnimatedContent class-name="tajuk" :distance="36" :duration=".8">
            <div><h2>Pilih ikut subjek</h2><p>Pengambilan sesi Jan {{ sesi }}. Tempat terhad.</p></div>
            <div class="anak">
                <button type="button" aria-label="Kelas sebelumnya" :disabled="kemajuan.kiri < .01" @click="gerak(-1)"><Ikon nama="kanan" /></button>
                <button type="button" aria-label="Kelas seterusnya" :disabled="kemajuan.kiri + kemajuan.lebar > .99" @click="gerak(1)"><Ikon nama="kanan" /></button>
            </div>
        </AnimatedContent>

        <div class="dulang">
            <div class="tab" role="group" aria-label="Tapis ikut subjek">
                <button v-for="s in pilihan" :key="s" type="button" :aria-pressed="dipilih === s" @click="dipilih = s"><Ikon :subjek="s" /><span>{{ s }}<small>{{ bilangan(s) }} kelas</small></span></button>
            </div>
            <div class="bingkai">
                <AnimatedContent :distance="120" direction="horizontal" :duration="1">
                    <div ref="rel" class="rel" tabindex="0" aria-label="Senarai kelas" @scroll.passive="ukur">
                        <div class="panel" aria-live="polite">
                            <Transition name="tukar" mode="out-in">
                                <div :key="dipilih">
                                    <h3>{{ dipilih === 'Semua' ? 'Semua subjek' : dipilih }}</h3>
                                    <p>{{ papar.length }} kelas untuk dipilih, yuran dari RM{{ yuranMula }} sebulan.</p>
                                    <Ikon :subjek="dipilih" />
                                </div>
                            </Transition>
                        </div>
                        <TransitionGroup name="kad" @before-leave="kunci">
                            <article v-for="k in papar" :key="k.nama" class="kad">
                                <SpotlightCard class-name="kulit" theme="dark" spotlight-color="#D9C2FF" :intensity=".14" :spotlight-size="300" :proximity="0">
                                    <span class="potret" :style="{ background: k.gambar[4] }"><img :src="`/images/utama/${k.gambar[0]}.webp`" alt="" loading="lazy" :style="{ width: `${k.gambar[1]}px`, '--g': `translate(-${k.gambar[2]}%, -${k.gambar[3]}%)`, transformOrigin: `${k.gambar[2]}% ${k.gambar[3]}%` }"></span>
                                    <div class="isi">
                                        <h3>{{ k.nama }}</h3>
                                        <p>{{ k.hariTeks }}<br>{{ k.waktu }}</p>
                                        <div class="harga"><strong><CountUp :to="k.yuran" prefix="RM" :duration="1.1" /><small> sebulan</small></strong><a :href="k.pautan" class="btn putih" :aria-label="`Daftar ${k.nama}`">Daftar</a></div>
                                        <p class="pertama">Bayaran pertama RM{{ k.jumlah }}, termasuk buku & modul</p>
                                    </div>
                                </SpotlightCard>
                            </article>
                        </TransitionGroup>
                    </div>
                </AnimatedContent>
                <div v-show="kemajuan.lebar < .99" class="kemajuan" aria-hidden="true"><i :style="{ transform: `translateX(${kemajuan.kiri * 100}%)` }"><b :style="{ width: `${kemajuan.lebar * 100}%` }" /></i></div>
            </div>
        </div>
    </div></section>
</template>

<style scoped>
.menu { padding: 128px 0 92px; background: radial-gradient(60% 50% at 100% 0, #D9C3FF, transparent), linear-gradient(#EADFFF, #F6F1FF); }
.menu :deep(.tajuk) { display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; margin-bottom: 32px; }
.menu :deep(.tajuk) p { margin-top: 8px; font-size: 19px; }
.anak { display: flex; gap: 10px; }
.anak button { width: 52px; height: 52px; display: grid; place-items: center; border-radius: 50%; background: var(--ungu); color: #fff; transition: transform .15s ease-out, background-color .25s, color .25s; }
.anak button:first-child { rotate: 180deg; }
.anak button:active { transform: scale(.92); }
.anak button:disabled { background: #fff; color: #A998C9; }

.dulang { display: grid; grid-template-columns: minmax(0, 1fr); gap: 26px; }
.tab { display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px; }
.tab button { position: relative; display: flex; gap: 14px; align-items: center; min-height: 92px; padding: 0 18px; border-radius: 26px; background: #fff; font-size: 18.5px; font-weight: 600; line-height: 1.15; text-align: left; color: var(--tua); --a: var(--ungu); --b: #C9ADF8; box-shadow: 0 14px 30px -20px rgba(58, 17, 128, .5); transition: background-color .3s, color .3s, transform .35s var(--keluar), box-shadow .3s; }
.tab small { display: block; margin-top: 4px; font-size: 15px; font-weight: 400; color: var(--teks); transition: color .3s; }
.tab :deep(.iks) { width: 46px; height: 46px; transition: transform .4s var(--keluar); }
.tab button :deep(path), .tab button :deep(rect) { transition: fill .3s; }
.tab button:hover { transform: translateY(-4px); } .tab button:hover :deep(.iks) { transform: rotate(-10deg) scale(1.12); }
.tab button:active { transform: scale(.97); }
.tab button[aria-pressed=true] { background: var(--ungu); color: #fff; --a: #fff; --b: #B994F5; box-shadow: 0 20px 34px -16px rgba(100, 39, 196, .8); }
.tab button[aria-pressed=true] small { color: #E9DDFD; }

/* Panel subjek mengisi ruang yang tinggal, jadi baris tidak pernah nampak kosong */
.panel { position: relative; flex: 1 0 292px; height: 440px; scroll-snap-align: start; scroll-margin-left: 4px; overflow: hidden; border-radius: 28px; padding: 28px; color: #F0E6FF; background: radial-gradient(80% 70% at 90% 100%, #A968FA, transparent), linear-gradient(150deg, #6427C4, #8440E6); --a: #fff; --b: #C9A6FF; }
.panel h3 { color: #fff; font-size: 38px; } .panel p { margin-top: 10px; max-width: 15em; font-size: 18px; line-height: 1.35; }
.panel :deep(.iks) { position: absolute; right: -28px; bottom: -34px; width: 250px; height: 250px; rotate: -10deg; }
.tukar-enter-active { transition: opacity .3s; } .tukar-enter-active :deep(.iks) { animation: ikon .7s var(--keluar); }
.tukar-leave-active { transition: opacity .12s; } .tukar-enter-from, .tukar-leave-to { opacity: 0; }
@keyframes ikon { from { transform: translate(60px, 70px) rotate(35deg) scale(.6); } }

.bingkai { min-width: 0; }
.rel { position: relative; display: flex; gap: 20px; overflow-x: auto; scroll-snap-type: x proximity; overflow-anchor: none; scrollbar-width: none; --tepi: max(24px, (100vw - 1180px) / 2); padding: 12px var(--tepi) 46px 4px; margin: -12px calc(var(--tepi) * -1) -24px -4px; min-height: 498px; }
.rel::-webkit-scrollbar { display: none; }
.kad { flex: 0 0 292px; height: 440px; scroll-snap-align: start; scroll-margin-left: 4px; }
.kad :deep(.kulit) { position: relative; height: 100%; border-radius: 28px; overflow: hidden; --spotlight-card-surface: #2A0D5E !important; box-shadow: none; transition: transform .45s var(--keluar), box-shadow .45s; }
.kad :deep(.spotlight-card__light) { z-index: 2; mix-blend-mode: screen; }
.kad :deep(.kulit) { padding: 0 !important; }
.kad .potret { position: absolute; inset: 0 0 158px; }
.potret img { transform: var(--g); transition: scale .7s var(--keluar); }
.isi { position: absolute; inset: auto 0 0; padding: 74px 20px 20px; background: linear-gradient(to top, #2A0D5E 160px, transparent); color: #E9DDFD; }
.isi h3 { color: #fff; font-size: 28px; }
.isi p { margin-top: 4px; font-size: 16px; line-height: 1.35; }
.harga { display: flex; justify-content: space-between; align-items: center; margin-top: 12px; }
.harga strong { font-size: 29px; font-weight: 700; line-height: 1; color: #fff; }
.harga small { font-size: 15px; font-weight: 400; color: #E9DDFD; }
.harga .btn { min-height: 46px; padding: 0 20px; }
.isi .pertama { margin-top: 12px; padding-top: 11px; border-top: 1px solid rgba(255, 255, 255, .16); font-size: 13.5px; }
@media (hover: hover) {
    .kad:hover :deep(.kulit) { transform: translateY(-8px); box-shadow: 0 26px 44px -20px rgba(58, 17, 128, .65) !important; }
    .kad:hover .potret img { scale: 1.07; }
}

.kad-move { transition: transform .5s var(--keluar); }
.kad-enter-active { transition: opacity .4s .08s, transform .5s .08s var(--keluar); }
.kad-leave-active { position: absolute; width: 292px; transition: opacity .2s, transform .2s ease-in; }
.kad-enter-from { opacity: 0; transform: translateY(24px) scale(.94); }
.kad-leave-to { opacity: 0; transform: scale(.94); }

.kemajuan { position: relative; height: 5px; border-radius: 9px; background: #D6C2F7; overflow: hidden; }
.kemajuan i { display: block; height: 100%; } .kemajuan b { display: block; height: 100%; border-radius: 9px; background: var(--ungu); transition: width .4s var(--keluar); }

@media (max-width: 1100px) { .tab button { padding: 0 12px; gap: 10px; font-size: 16.5px; } .tab :deep(.iks) { width: 34px; height: 34px; } }
@media (max-width: 980px) {
    .tab { display: flex; gap: 10px; overflow-x: auto; scrollbar-width: none; margin: -8px -24px; padding: 8px 24px 22px; }
    .tab button { flex: none; min-height: 72px; padding: 0 20px 0 14px; border-radius: 22px; white-space: nowrap; }
}
@media (max-width: 760px) {
    .menu { padding: 88px 0 60px; } .panel { display: none; }
    .anak { display: none; }
    .menu :deep(.tajuk) { margin-bottom: 22px; } .menu :deep(.tajuk) p { font-size: 17.5px; }
    .tab, .rel { margin-inline: -18px; padding-inline: 18px; } .rel { scroll-padding-left: 18px; }
    .kad { flex-basis: 284px; } .kad-leave-active { width: 284px; } .isi { padding-inline: 17px; } .harga .btn { padding: 0 17px; }
}
</style>
