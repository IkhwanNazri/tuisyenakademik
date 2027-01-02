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
const gerak = (arah) => rel.value.scrollBy({ left: arah * 268, behavior: 'smooth' })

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
                <button v-for="s in pilihan" :key="s" type="button" :aria-pressed="dipilih === s" :title="`${bilangan(s)} kelas`" @click="dipilih = s"><span class="bulat"><Ikon :subjek="s" /></span><span class="nama">{{ s }}</span></button>
            </div>
            <div class="bingkai">
                <AnimatedContent :distance="120" direction="horizontal" :duration="1">
                    <div ref="rel" class="rel" tabindex="0" aria-label="Senarai kelas" @scroll.passive="ukur">
                        <TransitionGroup name="kad" @before-leave="kunci">
                            <article v-for="k in papar" :key="k.nama" class="kad">
                                <SpotlightCard class-name="kulit" theme="dark" spotlight-color="#D9C2FF" :intensity=".14" :spotlight-size="300" :proximity="0">
                                    <span class="potret" :style="{ background: k.gambar[4] }"><img :src="`/images/utama/${k.gambar[0]}.webp`" alt="" loading="lazy" :style="{ width: `${k.gambar[1]}px`, '--g': `translate(-${k.gambar[2]}%, -${k.gambar[3]}%)`, transformOrigin: `${k.gambar[2]}% ${k.gambar[3]}%` }"></span>
                                    <span class="lencana">{{ k.hariTeks }}</span>
                                    <div class="isi">
                                        <h3>{{ k.nama }}</h3>
                                        <p>{{ k.waktu }}</p>
                                        <div class="harga"><strong><CountUp :to="k.yuran" prefix="RM" :duration="1.1" /><small>{{ k.harga_subjek ? ' satu subjek' : ' sebulan' }}</small></strong><a :href="k.pautan" class="btn daftar" :aria-label="`Daftar ${k.nama}`">Daftar</a></div>
                                        <p class="pertama">Bayaran pertama {{ k.harga_subjek ? 'dari ' : '' }}RM{{ k.jumlah }}, termasuk buku & modul</p>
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

/* Subjek di tepi kiri, kad kelas di sebelah */
.dulang { display: grid; grid-template-columns: 220px minmax(0, 1fr); align-items: start; gap: 24px; }
.tab { display: grid; gap: 8px; padding: 12px; border-radius: 28px; background: #fff; box-shadow: 0 20px 40px -28px rgba(58, 17, 128, .5); }
.tab button { display: flex; gap: 12px; align-items: center; min-height: 60px; padding: 6px 12px 6px 8px; border-radius: 18px; font-size: 17px; font-weight: 600; line-height: 1.15; text-align: left; color: var(--tua); --a: var(--ungu); --b: #C9ADF8; transition: background-color .3s, color .3s, transform .35s var(--keluar), box-shadow .3s; }
.bulat { display: grid; flex: none; width: 44px; height: 44px; place-items: center; border-radius: 14px; background: var(--lembut); transition: background-color .3s; }
.tab :deep(.iks) { width: 30px; height: 30px; transition: transform .4s var(--keluar); }
.tab button :deep(path), .tab button :deep(rect) { transition: fill .3s; }
.tab button:hover { background: var(--lembut); } .tab button:hover :deep(.iks) { transform: rotate(-10deg) scale(1.12); }
.tab button:active { transform: scale(.97); }
.tab button[aria-pressed=true] { background: var(--ungu); color: #fff; box-shadow: 0 14px 24px -12px rgba(100, 39, 196, .8); }
.tab button[aria-pressed=true] .bulat { background: #fff; }

.bingkai { min-width: 0; }
.rel { position: relative; display: flex; gap: 18px; overflow-x: auto; scroll-snap-type: x proximity; overflow-anchor: none; scrollbar-width: none; --tepi: max(24px, (100vw - 1180px) / 2); padding: 12px var(--tepi) 40px 4px; margin: -12px calc(var(--tepi) * -1) -20px -4px; min-height: 432px; }
.rel::-webkit-scrollbar { display: none; }
.kad { flex: 0 0 250px; height: 380px; scroll-snap-align: start; scroll-margin-left: 4px; }
.kad :deep(.kulit) { position: relative; height: 100%; border-radius: 26px; overflow: hidden; --spotlight-card-surface: #2A0D5E !important; box-shadow: none; transition: transform .45s var(--keluar), box-shadow .45s; }
.kad :deep(.spotlight-card__light) { z-index: 2; mix-blend-mode: screen; }
.kad :deep(.kulit) { padding: 0 !important; }
.kad .potret { position: absolute; inset: 0 0 150px; }
.potret img { transform: var(--g); transition: scale .7s var(--keluar); }
.lencana { position: absolute; top: 12px; left: 12px; z-index: 1; border-radius: 99px; background: #8B4CF0; padding: 4px 12px; font-size: 13.5px; font-weight: 600; color: #fff; }
.isi { position: absolute; inset: auto 0 0; padding: 60px 16px 16px; background: linear-gradient(to top, #2A0D5E 165px, transparent); color: #E9DDFD; }
.isi h3 { color: #fff; font-size: 22px; }
.isi p { margin-top: 4px; font-size: 15px; line-height: 1.35; }
.harga { display: grid; justify-items: start; gap: 10px; margin-top: 10px; }
.harga strong { font-size: 27px; font-weight: 700; line-height: 1; color: #fff; }
.harga small { font-size: 14px; font-weight: 400; color: #E9DDFD; }
.harga .daftar { min-height: 42px; padding: 0 22px; background: #8B4CF0; color: #fff; font-size: 16px; }
.harga .daftar:hover { background: #9D63F5; }
.isi .pertama { margin-top: 10px; font-size: 12.5px; color: #C9B6EE; }
@media (hover: hover) {
    .kad:hover :deep(.kulit) { transform: translateY(-8px); box-shadow: 0 26px 44px -20px rgba(58, 17, 128, .65) !important; }
    .kad:hover .potret img { scale: 1.07; }
}

.kad-move { transition: transform .5s var(--keluar); }
.kad-enter-active { transition: opacity .4s .08s, transform .5s .08s var(--keluar); }
.kad-leave-active { position: absolute; width: 250px; transition: opacity .2s, transform .2s ease-in; }
.kad-enter-from { opacity: 0; transform: translateY(24px) scale(.94); }
.kad-leave-to { opacity: 0; transform: scale(.94); }

.kemajuan { position: relative; height: 5px; border-radius: 9px; background: #D6C2F7; overflow: hidden; }
.kemajuan i { display: block; height: 100%; } .kemajuan b { display: block; height: 100%; border-radius: 9px; background: var(--ungu); transition: width .4s var(--keluar); }

@media (max-width: 760px) {
    .menu { padding: 88px 0 60px; }
    .anak { display: none; }
    .menu :deep(.tajuk) { margin-bottom: 22px; } .menu :deep(.tajuk) p { font-size: 17.5px; }
    .dulang { grid-template-columns: 88px minmax(0, 1fr); gap: 10px; }
    .tab { gap: 4px; padding: 6px; margin-left: -8px; border-radius: 24px; }
    .tab button { flex-direction: column; justify-content: center; gap: 4px; min-height: 76px; padding: 6px 2px; font-size: 12.5px; text-align: center; }
    .bulat { width: 40px; height: 40px; }
    .rel { margin-right: -18px; padding-right: 18px; gap: 12px; }
    .kad { flex-basis: 228px; } .kad-leave-active { width: 228px; }
}
</style>
