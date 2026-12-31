<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue'
import Ikon from './Ikon.vue'
import AnimatedContent from '../../Components/VueBits/AnimatedContent.vue'

const SABTU = [6, 13, 20, 27]
const CIRI = ['Bayar yuran bulanan', 'Simpan resit', 'Peringatan kelas']

// Telefon "hidup" sekali bila dilihat: tiga skrin berkembang, peringatan jatuh, kemudian yuran bertukar kepada Dibayar
const fon = ref(null)
const hidup = ref(false)
let pemerhati
onMounted(() => {
    pemerhati = new IntersectionObserver(([m]) => { if (m.isIntersecting) { hidup.value = true; pemerhati.disconnect() } }, { threshold: .3 })
    pemerhati.observe(fon.value)
})
onBeforeUnmount(() => pemerhati?.disconnect())
</script>

<template>
    <section id="ibubapa" class="app">
        <div class="dalam">
            <AnimatedContent class-name="kata" :distance="44" :stagger=".09">
                <h2>Semua urusan anak dalam satu app</h2>
                <p>Ibu bapa boleh log masuk dari telefon untuk semak kelas dan yuran.</p>
                <ul><li v-for="c in CIRI" :key="c"><Ikon nama="tanda" />{{ c }}</li></ul>
                <div><a href="/login" class="btn putih">Log masuk<Ikon nama="kanan" /></a></div>
            </AnimatedContent>
            <div ref="fon" class="pameran" :class="{ hidup }" aria-hidden="true">
                <div class="fon kiri">
                    <h3>Jadual</h3>
                    <div class="slot"><b>Sabtu</b>Tingkatan 1<span>8.30am – 10.30am</span></div>
                    <div class="baris"><Ikon nama="buku" /><span><b>Bahasa Inggeris</b>Tingkatan 1</span></div>
                    <div class="baris"><Ikon nama="buku" /><span><b>Matematik</b>Tingkatan 1</span></div>
                    <div class="baris"><Ikon nama="loceng" /><span><b>Peringatan</b>Sehari sebelum kelas</span></div>
                    <div class="slot lagi"><b>Sabtu depan</b>Tingkatan 1<span>8.30am – 10.30am</span></div>
                </div>
                <div class="fon kanan">
                    <h3>Resit</h3>
                    <div class="resit"><Ikon nama="tanda" />Bayaran diterima<b>RM80</b></div>
                    <div class="baris"><span><b>Tingkatan 1</b>Yuran bulanan</span></div>
                    <div class="baris"><span><b>Simpan resit</b>Buka bila-bila masa</span></div>
                    <div class="resit lagi">Bulan lepas<b>RM80</b></div>
                </div>
                <div class="fon tengah">
                    <div class="tolak"><Ikon nama="loceng" /><span><b>Kelas esok pagi</b>Tingkatan 1, 8.30am</span></div>
                    <h3>Hari ini</h3>
                    <div class="seterusnya">Kelas seterusnya<b>Tingkatan 1</b>Sabtu, 8.30am</div>
                    <div class="baris"><Ikon nama="duit" /><span><b>Yuran bulan ini</b>RM80</span><em>Dibayar</em></div>
                    <div class="baris"><Ikon nama="borang" /><span><b>Resit</b>Lihat dan simpan</span></div>
                    <div class="baris"><Ikon nama="kalendar" /><span><b>Jadual</b>Sabtu pagi</span></div>
                    <div class="bulan"><i v-for="n in 28" :key="n" :class="{ ada: SABTU.includes(n) }">{{ n }}</i></div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.app { overflow: hidden; background: radial-gradient(46% 90% at 72% 60%, #A263F6, transparent 75%), linear-gradient(115deg, #2C0B66, #5A20B8 55%, #6427C4); color: #E9DDFD; }
.dalam { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.45fr); gap: 30px; width: min(1440px, 100%); margin-inline: auto; padding-left: max(24px, (min(100vw, 1440px) - 1180px) / 2); }
.app :deep(.kata) { align-self: center; padding: 90px 0; }
.app h2 { color: #fff; font-size: clamp(34px, 4.1vw, 57px); }
.app :deep(.kata) > p { margin: 18px 0 26px; max-width: 24em; font-size: 20px; }
.app ul { display: grid; gap: 12px; margin-bottom: 34px; font-size: 19px; font-weight: 500; color: #fff; }
.app li { display: flex; gap: 12px; align-items: center; }
.app li .ik { width: 28px; height: 28px; padding: 6px; border-radius: 50%; background: #fff; color: var(--ungu); stroke-width: 3.2; }
.pameran { position: relative; height: 690px; }
.fon { position: absolute; left: 50%; top: 74px; width: 300px; height: 650px; margin-left: -150px; padding: 32px 19px; border: 9px solid #17052F; border-radius: 50px; background: #fff; color: var(--teks); font-size: 15px; line-height: 1.3; box-shadow: 0 40px 70px -20px rgba(18, 3, 42, .7); transition: transform 1.1s var(--keluar), opacity .5s; }
/* Tiga telefon berkembang keluar dari tengah */
.tengah { transform: translateY(90px); } .hidup .tengah { transform: none; }
.kiri, .kanan { opacity: 0; transform: translateY(130px) scale(.86); }
.hidup .kiri { opacity: 1; transform: translate(-262px, 74px) rotate(-7deg) scale(.9); transition-delay: .15s; }
.hidup .kanan { opacity: 1; transform: translate(262px, 74px) rotate(7deg) scale(.9); transition-delay: .15s; }
.fon h3 { margin: 6px 0 14px; font-size: 24px; transition: opacity .3s; }
.fon b { display: block; font-size: 16.5px; color: var(--tua); }
.seterusnya, .slot, .resit { padding: 17px; border-radius: 21px; background: linear-gradient(120deg, #8A4BE8, #5A24B0); color: #F0E6FF; }
.seterusnya b, .slot b { font-size: 22px; color: #fff; }
.slot, .resit { background: var(--lembut); color: var(--teks); } .slot b { color: var(--ungu); } .slot span { display: block; }
.resit { display: grid; justify-items: center; gap: 6px; padding: 24px 16px; } .resit b { font-size: 36px; line-height: 1.1; }
.resit .ik { width: 52px; height: 52px; padding: 13px; border-radius: 50%; background: var(--ungu); color: #fff; stroke-width: 3; }
.lagi { margin-top: 18px; } .kanan { padding-left: 40px; }
.bulan { display: grid; grid-template-columns: repeat(7, 1fr); gap: 3px; margin-top: 14px; }
.bulan i { display: grid; place-items: center; aspect-ratio: 1; border-radius: 50%; font-style: normal; font-size: 14px; } .bulan .ada { background: var(--ungu); color: #fff; font-weight: 600; }
.baris { display: flex; gap: 11px; align-items: center; padding: 14px 0; border-bottom: 1px solid var(--garis); }
.baris .ik { width: 42px; height: 42px; padding: 10px; border-radius: 13px; background: var(--lembut); color: var(--ungu); }
.baris em { margin-left: auto; padding: 5px 11px; border-radius: 99px; background: var(--ungu); color: #fff; font-style: normal; font-weight: 600; font-size: 13px; opacity: 0; scale: .5; transition: opacity .3s 1.9s, scale .45s 1.9s var(--keluar); }
.tolak { position: absolute; z-index: 2; left: 10px; right: 10px; top: 12px; display: flex; gap: 11px; align-items: center; padding: 11px 13px; border-radius: 20px; background: #fff; box-shadow: 0 14px 30px -8px rgba(33, 9, 63, .4); opacity: 0; transform: translateY(-45%) scale(.9); transition: opacity .3s .9s, transform .6s .9s var(--keluar); }
.tolak .ik { width: 38px; height: 38px; padding: 9px; border-radius: 12px; background: var(--ungu); color: #fff; }
.hidup .tolak { opacity: 1; transform: none; } .hidup .tolak .ik { animation: goyang .7s 1.4s ease-in-out; }
.hidup .tengah h3 { opacity: 0; transition-delay: .9s; }
.hidup .baris em { opacity: 1; scale: 1; }
@keyframes goyang { 20%, 60% { transform: rotate(-12deg); } 40%, 80% { transform: rotate(12deg); } }

@media (max-width: 1200px) { .app :deep(.kata) > p { max-width: 17em; } .hidup .kiri { transform: translate(-170px, 84px) rotate(-9deg) scale(.86); } .hidup .kanan { transform: translate(170px, 84px) rotate(9deg) scale(.86); } }
@media (max-width: 980px) {
    .dalam { grid-template-columns: minmax(0, 1fr); gap: 0; padding: 0 24px; }
    .app :deep(.kata) { padding: 72px 0 0; } .pameran { height: 560px; } .fon { top: 50px; }
}
@media (max-width: 760px) {
    .dalam { padding: 0 18px; } .app :deep(.kata) > p { font-size: 18px; } .pameran { height: 480px; } .fon { top: 40px; width: 262px; margin-left: -131px; padding-inline: 15px; font-size: 14px; }
    .hidup .kiri { transform: translate(-112px, 80px) rotate(-10deg) scale(.84); } .hidup .kanan { transform: translate(112px, 80px) rotate(10deg) scale(.84); }
}
</style>
