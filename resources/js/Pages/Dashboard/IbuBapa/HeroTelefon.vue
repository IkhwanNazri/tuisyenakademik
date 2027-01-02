<script setup>
/**
 * Kepala ungu di telefon: salam ibu bapa dan kelas seterusnya bagi anak yang dipilih.
 * Butang 1, 2 menukar anak untuk seluruh dashboard. Urutan diubah dalam ikon Lain-lain.
 */
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import ButangLoceng from '../../../Components/ButangLoceng.vue'
import KepalaHero from './KepalaHero.vue'
import { useAlertKelas } from '../../../composables/useAlertKelas.js'
import { bilaKelas, namaPendek } from '../../../composables/kelas.js'

const props = defineProps({ anak: { type: Array, required: true } })
const dipilih = defineModel({ type: Number })

const nama = computed(() => namaPendek(usePage().props.auth.user.name))
const semasa = computed(() => props.anak.find((a) => a.daftar_id === dipilih.value))
const kelas = computed(() => semasa.value?.kelasAkanDatang)

// Titik merah pada nombor anak yang ada notis belum dibaca
const { bacaAnak, adaBelumBaca } = useAlertKelas()
const pilih = (a) => {
    dipilih.value = a.daftar_id
    bacaAnak(a)
}
</script>

<template>
    <KepalaHero>
        <template #butang><ButangLoceng class="bg-white/15" /></template>

        <h1 class="text-2xl font-bold leading-[1.35] tracking-tight">Hai, <span class="sorot bg-[#FFD84D] text-[#241A3D]">{{ nama }}</span></h1>

        <Transition name="tukar" mode="out-in">
            <div v-if="semasa" :key="dipilih" data-tour="hero" class="mt-1.5">
                <p class="text-lg font-semibold leading-[1.45]">
                    <span class="sorot bg-white text-purple-900">{{ namaPendek(semasa.nama) }}</span>
                    {{ kelas ? 'ada kelas' : 'belum ada kelas' }}
                    <span v-if="kelas" class="relative block w-fit whitespace-nowrap text-[1.375rem] font-bold leading-tight text-[#FFD84D]">{{ bilaKelas(kelas) }}
                        <svg viewBox="0 0 120 10" preserveAspectRatio="none" aria-hidden="true" class="absolute -bottom-2 left-0 h-2.5 w-full"><path class="garis" pathLength="1" d="M3 6.500C34 2.500 78 2.500 117 5" fill="none" stroke="#FFD84D" stroke-width="3.500" stroke-linecap="round" /></svg>
                    </span>
                </p>
                <p class="mt-2.5 text-sm leading-snug text-white/90">{{ semasa.kelas }}<template v-if="kelas"><br>{{ kelas.masa }}</template></p>
            </div>
            <p v-else class="mt-2 text-lg font-semibold text-[#FFD84D]">Jom belajar sama-sama</p>
        </Transition>

        <!-- Tukar anak -->
        <div v-if="anak.length > 1" role="group" aria-label="Pilih anak" class="mt-2.5 flex gap-2">
            <button
                v-for="(a, i) in anak" :key="a.daftar_id" type="button" :aria-pressed="a.daftar_id === dipilih" :aria-label="`Anak ${i + 1}, ${namaPendek(a.nama)}`"
                class="nombor relative grid size-11 place-items-center rounded-full text-lg font-bold" :class="a.daftar_id === dipilih ? 'bg-[#FFD84D] text-[#241A3D]' : 'bg-white/20 text-white'"
                @click="pilih(a)"
            >
                {{ i + 1 }}
                <span v-if="a.daftar_id !== dipilih && adaBelumBaca(a)" class="absolute right-0 top-0 size-3 rounded-full bg-[#FF5C7A] ring-2 ring-[#4C1597]"></span>
            </button>
        </div>
    </KepalaHero>
</template>

<style scoped>
.nombor { transition: transform .12s ease-out, background-color .2s; }
.nombor:active { transform: scale(.9); }
.nombor:focus-visible { outline: 3px solid #fff; outline-offset: 2px; }
.tukar-enter-active { transition: transform .28s cubic-bezier(.2, .9, .3, 1), opacity .2s; }
.tukar-leave-active { transition: opacity .1s; }
.tukar-enter-from { opacity: 0; transform: translateX(24px); }
.tukar-leave-to { opacity: 0; }
@media (prefers-reduced-motion: reduce) { .tukar-enter-from { transform: none; } }
</style>
