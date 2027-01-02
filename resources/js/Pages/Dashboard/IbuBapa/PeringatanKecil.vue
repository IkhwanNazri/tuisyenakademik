<script setup>
// Jalur peringatan nipis di atas banner, untuk anak yang dipilih sahaja: peringatan kelas dan yuran belum dibayar.
// Yuran anak lain ada dalam Notis (loceng).
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { ikonLoceng, ikonDompet } from '../../../ikon/biskit.js'
import Ikon from '../../../Components/Ikon.vue'
import IkonHias from '../../../Components/IkonHias.vue'
import { useAlertKelas } from '../../../composables/useAlertKelas.js'
import { bilaKelas, namaPendek } from '../../../composables/kelas.js'
import { rm } from '../../../composables/format.js'

const props = defineProps({ anak: { type: Object, required: true } }) // anak yang dipilih

const { senarai, disorok, sorok, yuranBelum } = useAlertKelas()
const yuranAnak = computed(() => yuranBelum.value.filter((y) => y.daftar_id === props.anak.daftar_id))
const peringatan = computed(() => senarai.value.filter((a) => a.kelas === props.anak.kelas && !disorok.value.includes(a.kunci)).slice(0, 2))
</script>

<template>
    <ul v-if="peringatan.length || yuranAnak.length" class="space-y-2">
        <li v-for="p in peringatan" :key="p.kunci" class="kad-kilat flex min-h-14 items-center gap-3 px-3 py-2">
            <IkonHias :ikon="ikonLoceng" tema="merah" :saiz="38" class="loceng" />
            <p class="min-w-0 flex-1 text-[13px] leading-snug">
                <span class="block text-[15px] font-bold first-letter:uppercase">{{ bilaKelas(p) }}, {{ p.masa.split(' - ')[0] }}</span>
                {{ p.topik }}<template v-if="p.nota">. {{ p.nota }}</template>
            </p>
            <button type="button" :aria-label="`Padam peringatan ${p.topik}`" class="-mr-1.5 grid size-11 shrink-0 place-items-center rounded-full text-[#6B6680] active:scale-[.9] dark:text-[#A9A4C0]" @click="sorok(p.kunci)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="size-4" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
            </button>
        </li>
        <li v-for="y in yuranAnak" :key="y.daftar_id">
            <Link href="/user/bayaran" class="kad-kilat yuran text-white flex min-h-14 items-center gap-3 px-3 py-2">
                <span class="grid size-[38px] shrink-0 place-items-center rounded-xl bg-white text-[24px] text-[#C4183C]"><Ikon :ikon="ikonDompet" /></span>
                <span class="min-w-0 flex-1 text-[13px] leading-snug">{{ namaPendek(y.nama) }} belum bayar yuran {{ y.bulan }}<span class="block text-[17px] font-bold leading-tight tabular-nums">{{ rm(y.baki) }}</span></span>
                <span class="butang-gel px-5 py-2 text-sm font-bold">Bayar</span>
            </Link>
        </li>
    </ul>
</template>

<style scoped>
.yuran,
.dark .yuran {
    background: linear-gradient(180deg, #E5304F, #B8123A);
    box-shadow: inset 0 2px 1px rgba(255, 255, 255, .45), inset 0 -3px 6px rgba(90, 0, 25, .35), 0 14px 24px -16px rgba(184, 18, 58, .9);
    transition: transform .12s ease;
}
.yuran:active { transform: scale(.98); }
.yuran:focus-visible { outline: 3px solid #A78BFA; outline-offset: 2px; }
.loceng { transform-origin: 50% 0; animation: goyang .7s ease-in-out .5s 2; }
@keyframes goyang { 20% { transform: rotate(-12deg); } 45% { transform: rotate(10deg); } 70% { transform: rotate(-5deg); } }
@media (prefers-reduced-motion: reduce) { .loceng { animation: none; } }
</style>
