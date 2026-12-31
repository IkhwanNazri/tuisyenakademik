<script setup>
/**
 * Jadual di telefon: jalur minggu di atas, garis masa kelas di bawah.
 * Semua anak dipapar serentak, setiap anak satu warna.
 */
import { computed, ref } from 'vue'
import Ikon from '../../Components/Ikon.vue'
import Helaian from '../../Components/Helaian.vue'
import KalenderMini from '../Dashboard/Papan/KalenderMini.vue'
import KadKelas from './KadKelas.vue'
import { ikonBulan, ikonKalendarPenuh, ikonKanan, ikonKiri, ikonSubuh } from '../../ikon/biskit.js'
import { dariKunci, namaPendek } from '../../composables/kelas.js'
import { useJadualMinggu } from '../../composables/useJadualMinggu.js'

const props = defineProps({
    anak: { type: Array, required: true }, // guru: satu baris satu kelas, tanpa `nama`
    kalendar: { type: Array, required: true },
    kosong: { type: String, default: 'Jadual muncul selepas pendaftaran selesai.' },
})

const { hariIni, dipilih, minggu, kelasHari, selepas, kedudukanKini, sedangJalan, tukarMinggu } = useJadualMinggu(() => props.anak, () => props.kalendar)
const bulanPenuh = ref(null)

const tulis = (tarikh, pilihan) => dariKunci(tarikh).toLocaleDateString('ms-MY', pilihan)
const tajukHari = computed(() => (dipilih.value === hariIni ? 'Hari ini' : tulis(dipilih.value, { weekday: 'long', day: 'numeric', month: 'long' })))
const ringkasan = computed(() => {
    const kelas = kelasHari.value.filter((k) => k.anak)
    if (kelas.length && !kelas[0].anak.nama) return `${kelas.length} kelas untuk diajar`

    const nama = [...new Set(kelas.map((k) => namaPendek(k.anak.nama)))]
    return nama.length ? `${nama.join(' dan ')} ada kelas` : 'Tiada kelas, boleh rehat'
})
const pagi = computed(() => kelasHari.value.find((k) => k.anak)?.minitMula < 12 * 60)
</script>

<template>
    <div class="jadual min-h-full text-[#2A2440] dark:text-[#EEEBFA]">
        <header class="px-4 pb-5 pt-[max(env(safe-area-inset-top),20px)]">
            <div class="flex items-center justify-between">
                <h1 class="text-[28px] font-bold tracking-tight">Jadual</h1>
                <button type="button" aria-label="Kalendar bulan penuh" class="kad-kilat bulat grid size-12 place-items-center text-2xl" @click="bulanPenuh.buka()"><Ikon :ikon="ikonKalendarPenuh" /></button>
            </div>

            <div class="mt-2 flex items-center justify-center gap-1">
                <button type="button" aria-label="Minggu sebelum" class="grid size-11 place-items-center text-xl" @click="tukarMinggu(-1)"><Ikon :ikon="ikonKiri" :tebal="2" /></button>
                <p class="min-w-[11.5rem] text-center text-[15px] font-medium">Minggu {{ tulis(minggu[0].tarikh, { day: 'numeric', month: 'long' }) }}</p>
                <button type="button" aria-label="Minggu seterusnya" class="grid size-11 place-items-center text-xl" @click="tukarMinggu(1)"><Ikon :ikon="ikonKanan" :tebal="2" /></button>
            </div>

            <div class="mt-1 grid grid-cols-7 gap-1.5">
                <button
                    v-for="h in minggu" :key="h.tarikh" type="button" class="hari" :class="{ 'hari-cuti': h.cuti, 'hari-dipilih': h.tarikh === dipilih }"
                    :aria-pressed="h.tarikh === dipilih" :aria-label="`${tulis(h.tarikh, { weekday: 'long', day: 'numeric', month: 'long' })}${h.warna.length ? ', ada kelas' : ''}`" @click="dipilih = h.tarikh"
                >
                    <span class="hari-nama">{{ h.label }}</span>
                    <span class="block pt-1 text-lg font-bold leading-tight tabular-nums" :class="h.hariIni && 'underline decoration-2 underline-offset-2'">{{ h.nombor }}</span>
                    <span class="flex h-2.5 items-start justify-center gap-0.5 pt-0.5"><i v-for="w in h.warna" :key="w" class="size-1.5 rounded-full" :class="`titik-${w}`"></i></span>
                </button>
            </div>
        </header>

        <section class="lembar px-4 pb-32 pt-5">
            <h2 class="text-xl font-bold tracking-tight">{{ tajukHari }}</h2>
            <p class="text-[15px] text-[#5F5A75] dark:text-[#B4AFCA]">{{ ringkasan }}</p>

            <!-- Garis masa hari yang dipilih -->
            <ol :key="dipilih" class="garis-masa mt-5">
                <li v-if="kelasHari.length" class="baris">
                    <div class="rel"><Ikon :ikon="pagi ? ikonSubuh : ikonBulan" class="text-[26px]" :class="pagi ? 'text-orange-500' : 'text-violet-600 dark:text-violet-300'" /></div>
                </li>
                <template v-for="(k, i) in kelasHari" :key="k.id">
                    <li v-if="kedudukanKini === i" class="baris"><div class="rel rel-hijau"><span class="kini">Sekarang</span></div></li>
                    <li class="baris"><div class="rel"><time>{{ k.mula }}</time></div><KadKelas :kelas="k" :sedang="sedangJalan(k)" /></li>
                </template>
                <li v-if="kelasHari.length && kedudukanKini === kelasHari.length" class="baris"><div class="rel rel-hijau"><span class="kini">Sekarang</span></div></li>
            </ol>

            <template v-if="selepas.length">
                <h2 class="mb-3 text-lg font-bold tracking-tight">Lepas ini</h2>
                <ol class="garis-masa">
                    <li v-for="k in selepas" :key="k.id" class="baris">
                        <div class="rel"><time :datetime="k.tarikh" class="text-center">{{ tulis(k.tarikh, { weekday: 'long' }) }}<b class="block text-base leading-tight">{{ tulis(k.tarikh, { day: 'numeric', month: 'short' }) }}</b></time></div>
                        <KadKelas :kelas="k" />
                    </li>
                </ol>
            </template>
            <p v-if="!anak.length" class="kad-kilat p-6 text-center">{{ kosong }}</p>
        </section>

        <Helaian ref="bulanPenuh" tajuk="Kalendar"><KalenderMini :acara="kalendar" /></Helaian>
    </div>
</template>

<style scoped>
.jadual { background: radial-gradient(90% 260px at 85% 0, #D9C7FF, transparent), radial-gradient(80% 240px at 0 60px, #CFE6FF, transparent), #F1ECFB; }
.dark .jadual { background: radial-gradient(90% 260px at 85% 0, #3A2470, transparent), #0F0E17; }
.bulat { border-radius: 50%; corner-shape: round; }

/* Petak hari macam helai kalendar: kepala berwarna, nombor di bawah */
.hari {
    overflow: hidden;
    border-radius: 13px;
    background: linear-gradient(180deg, #fff 55%, #F4EFFD);
    box-shadow: 0 8px 14px -10px rgba(60, 35, 130, .55);
    transition: transform .12s ease;
}
.hari:active { transform: scale(.94); }
.hari:focus-visible { outline: 3px solid #A78BFA; outline-offset: 2px; }
.hari-nama { display: block; padding: 3px 0; background: linear-gradient(180deg, #EFE8FF, #DDD0FB); color: #4C1D95; font-size: 12px; font-weight: 600; }
.hari-cuti { color: #B4234A; }
.hari-cuti .hari-nama { background: linear-gradient(180deg, #F58CA5, #D93A62); color: #fff; }
.hari-dipilih { background: linear-gradient(180deg, #DCCBFF, #C9B1FF); color: #3B0F80; }
.hari-dipilih .hari-nama { background: linear-gradient(180deg, #9361F0, #5B21B6); color: #fff; }
.dark .hari:not(.hari-dipilih) { background: linear-gradient(180deg, #2A2640, #1D1A2C); }
.dark .hari-cuti:not(.hari-dipilih) { color: #FDA4AF; }
.titik-ungu { background: #6D28D9; }
.titik-kuning { background: #F59E0B; }
.titik-biru { background: #2563EB; }
.titik-jambu { background: #DB2777; }

.lembar { min-height: 60vh; border-radius: 30px 30px 0 0; background: #FBF9FF; box-shadow: inset 0 2px 0 #fff, 0 -12px 28px -22px rgba(60, 35, 130, .6); }
.dark .lembar { background: #15131F; box-shadow: none; }

/* Rel kiri: masa, kemudian titik-titik hingga baris seterusnya */
.baris { display: grid; grid-template-columns: clamp(52px, 16vw, 62px) minmax(0, 1fr); gap: 10px; padding-bottom: 14px; }
.rel { position: relative; display: flex; flex-direction: column; align-items: center; min-height: 44px; color: #4F4A66; font-size: 13px; font-weight: 500; font-variant-numeric: tabular-nums; }
.rel::after {
    content: '';
    flex: 1;
    width: 5px;
    margin: 6px 0 -8px;
    background: radial-gradient(circle, #C9C2DB 2.2px, transparent 2.6px) center top / 5px 10px repeat-y;
}
.rel-hijau::after { background-image: radial-gradient(circle, #22B35E 2.2px, transparent 2.6px); }
.garis-masa > .baris:last-child .rel::after { display: none; }
.dark .rel { color: #C9C4DE; }
.kini { padding: 3px 7px; border-radius: 99px; background: linear-gradient(180deg, #2FA862, #157A41); color: #fff; font-size: 12px; font-weight: 600; box-shadow: inset 0 1px 1px rgba(255, 255, 255, .6); }

.garis-masa { animation: masuk .3s cubic-bezier(.2, .9, .3, 1); }
@keyframes masuk { from { opacity: 0; transform: translateX(14px); } }
@media (prefers-reduced-motion: reduce) { .garis-masa { animation: none; } }
</style>
