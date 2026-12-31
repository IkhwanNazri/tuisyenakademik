<script setup>
// Yuran setahun sebagai helai kalendar: kepala = bulan, badan = cop status.
import { computed } from 'vue'
import { ikonTanda } from '../../../ikon/biskit.js'
import Ikon from '../../../Components/Ikon.vue'

const props = defineProps({ status: { type: Object, required: true } }) // { Januari: 'dibayar' | 'separa' | 'belum' | 'tiada' }

const LABEL = { dibayar: 'Selesai', separa: 'Separuh', belum: 'Belum', akan: 'Nanti', tiada: 'Tiada' }
const bulanIni = new Date().getMonth()

// Bulan hadapan belum perlu dibayar, jadi tidak ditanda merah
const senarai = computed(() => Object.entries(props.status).map(([bulan, status], i) => ({
    bulan,
    rupa: status === 'belum' && i > bulanIni ? 'akan' : status,
    kini: i === bulanIni,
})))
const bil = (rupa) => senarai.value.filter((b) => b.rupa === rupa).length
const selesai = computed(() => bil('dibayar'))
const perluBayar = computed(() => bil('belum') + bil('separa'))
</script>

<template>
    <div>
        <p class="flex flex-wrap gap-x-4 text-[15px] font-semibold">
            <span v-if="selesai" class="text-emerald-700 dark:text-emerald-300">{{ selesai }} bulan selesai</span>
            <span v-if="perluBayar" class="text-[#C4183C] dark:text-rose-300">{{ perluBayar }} bulan belum habis bayar</span>
        </p>

        <ol class="mt-4 grid grid-cols-4 gap-2.5 sm:grid-cols-6">
            <li v-for="b in senarai" :key="b.bulan" class="helai" :class="[`helai-${b.rupa}`, b.kini && 'helai-kini']" :aria-current="b.kini ? 'date' : undefined">
                <span class="kepala"><span aria-hidden="true">{{ b.bulan.slice(0, 3) }}</span><span class="sr-only">{{ b.bulan }}</span></span>
                <span class="cop"><Ikon v-if="b.rupa === 'dibayar'" :ikon="ikonTanda" :tebal="2.5" /></span>
                <span class="block pb-2 text-xs font-medium">{{ LABEL[b.rupa] }}</span>
            </li>
        </ol>
    </div>
</template>

<style scoped>
.helai { --warna: #CFC8E0; --latar: #F7F4FC; --teks: #5F5A75; overflow: hidden; border-radius: 16px; background: var(--latar); color: var(--teks); text-align: center; }
.kepala { display: block; padding: 4px 0; background: var(--warna); font-size: 13px; font-weight: 700; }
.cop { display: grid; place-items: center; width: 28px; height: 28px; margin: 9px auto 5px; border: 2.5px solid var(--warna); border-radius: 50%; font-size: 18px; }

.helai-dibayar { --warna: #2FB970; --latar: #E4F8EC; --teks: #14633A; }
.helai-dibayar .kepala { color: #06341B; }
.helai-dibayar .cop { background: var(--warna); color: #fff; }
.helai-separa { --warna: #FFC02E; --latar: #FFF4D6; --teks: #6B4600; }
.helai-separa .cop { background: linear-gradient(0deg, var(--warna) 50%, transparent 50%); }
.helai-belum { --warna: #D6264B; --latar: #FDE8EC; --teks: #9B1433; }
.helai-belum .kepala { color: #fff; }
.helai-tiada { --latar: transparent; box-shadow: inset 0 0 0 1.5px #E6E0F2; }
.helai-tiada .kepala { background: transparent; }
.helai-tiada .cop { border-style: dashed; }
.helai-kini { outline: 3px solid #7C3AED; outline-offset: 2px; }

.dark .helai { --warna: #4A4468; --latar: #242136; --teks: #C9C4DE; }
.dark .helai-dibayar { --warna: #2FB970; --latar: #14352A; --teks: #A7F0C6; }
.dark .helai-separa { --warna: #E0A21B; --latar: #3B2F12; --teks: #FFE09A; }
.dark .helai-separa .kepala { color: #2B1D00; }
.dark .helai-belum { --warna: #D6264B; --latar: #43182A; --teks: #FFC2CF; }
.dark .helai-tiada { --latar: transparent; box-shadow: inset 0 0 0 1.5px #3A3553; }
</style>
