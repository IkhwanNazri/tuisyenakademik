<script setup>
/**
 * Notis untuk ibu bapa: alert kelas dan yuran belum dibayar.
 * - kad timbul di atas skrin sehingga ditekan "Faham"
 * - senarai penuh dibuka dari loceng: window.dispatchEvent(new Event('buka-alert'))
 */
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import { ikonLoceng } from '../ikon/biskit.js'
import IkonHias from './IkonHias.vue'
import { useAlertKelas } from '../composables/useAlertKelas.js'
import { bilaKelas, namaPendek } from '../composables/kelas.js'
import { rm } from '../composables/format.js'
import { useAnakDipilih } from '../composables/useAnakDipilih.js'

defineProps({ timbul: { type: Boolean, default: true } }) // false = senarai dari loceng sahaja

const { senarai, belumBaca, yuranBelum, baca, bacaSemua } = useAlertKelas()
const terkini = computed(() => belumBaca.value[0])

// Halaman bayaran terus buka anak yang ditekan
const { dipilih } = useAnakDipilih(() => yuranBelum.value)
const bukaBayaran = (yuran) => {
    dipilih.value = yuran.daftar_id
    helaian.value.close()
}

const helaian = ref(null)
const buka = () => {
    bacaSemua()
    helaian.value.showModal()
}
const tekanLuar = (e) => {
    if (e.target === helaian.value) helaian.value.close()
}
onMounted(() => window.addEventListener('buka-alert', buka))
onBeforeUnmount(() => window.removeEventListener('buka-alert', buka))
</script>

<template>
    <Teleport to="body">
        <Transition name="alert-naik">
            <div v-if="timbul && terkini" :key="terkini.kunci" role="status" class="alert-kelas fixed inset-x-3 top-[max(env(safe-area-inset-top),12px)] z-[60] mx-auto flex max-w-md items-center gap-3 p-3 text-[#29233F] dark:text-[#EEEBFA] md:bottom-6 md:left-auto md:top-auto md:right-6 md:mx-0 md:w-[420px]">
                <IkonHias :ikon="ikonLoceng" tema="kuning" :saiz="48" />
                <div class="min-w-0 flex-1">
                    <p class="font-semibold">{{ terkini.kelas }}, {{ bilaKelas(terkini) }}</p>
                    <p class="text-sm">{{ terkini.topik }}, {{ terkini.masa }}</p>
                </div>
                <button type="button" class="h-11 shrink-0 rounded-full bg-purple-900 px-5 text-sm font-semibold text-white active:scale-[.96] dark:bg-violet-600" @click="baca([terkini.kunci])">Faham</button>
            </div>
        </Transition>

        <dialog ref="helaian" class="helaian-qr" aria-labelledby="tajuk-alert" @click="tekanLuar">
            <div class="p-6">
                <h2 id="tajuk-alert" class="text-xl font-semibold">Notis</h2>
                <ul v-if="yuranBelum.length" class="mt-3 space-y-2">
                    <li v-for="y in yuranBelum" :key="y.daftar_id" class="flex items-center gap-3 rounded-3xl bg-[#FDE8EC] p-4 dark:bg-rose-500/15">
                        <p class="min-w-0 flex-1 text-sm">
                            <span class="block break-words text-base font-semibold">{{ namaPendek(y.nama) }} belum bayar yuran</span>
                            {{ y.bulan }}, baki {{ rm(y.baki) }}
                        </p>
                        <Link href="/user/bayaran" class="grid h-11 shrink-0 place-items-center rounded-full bg-[#C4183C] px-5 text-sm font-semibold text-white active:scale-[.96]" @click="bukaBayaran(y)">Bayar</Link>
                    </li>
                </ul>
                <p v-if="!senarai.length && !yuranBelum.length" class="py-8 text-center text-[#6B6680] dark:text-[#A9A4C0]">Tiada notis buat masa ini.</p>
                <ul v-if="senarai.length" class="mt-3 divide-y divide-[#EEEAF6] dark:divide-white/10">
                    <li v-for="a in senarai" :key="a.kunci" class="py-3">
                        <p class="font-semibold">{{ a.kelas }}, {{ bilaKelas(a) }}</p>
                        <p>{{ a.topik }}</p>
                        <p class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">{{ a.masa }}</p>
                        <p v-if="a.nota" class="mt-1 text-sm">{{ a.nota }}</p>
                    </li>
                </ul>
                <button type="button" class="mt-4 h-12 w-full rounded-full bg-[#F3EFFA] font-semibold active:scale-[.98] dark:bg-white/10" @click="helaian.close()">Tutup</button>
            </div>
        </dialog>
    </Teleport>
</template>

<style>
.alert-kelas { border-radius: 26px; background: rgba(255, 255, 255, .92); backdrop-filter: blur(20px) saturate(180%); box-shadow: inset 0 1px 0 #fff, 0 24px 48px -18px rgba(60, 35, 130, .6); }
.dark .alert-kelas { background: rgba(38, 35, 58, .95); box-shadow: 0 0 0 1px rgba(255, 255, 255, .1), 0 24px 48px -18px #000; }
@supports (corner-shape: squircle) { .alert-kelas { border-radius: 46px; corner-shape: squircle; } }
.alert-naik-enter-active { transition: transform .5s cubic-bezier(.2, .9, .3, 1), opacity .3s; }
.alert-naik-leave-active { transition: transform .25s ease-in, opacity .2s; }
.alert-naik-enter-from, .alert-naik-leave-to { opacity: 0; transform: translateY(-60px) scale(.94); }
@media (prefers-reduced-motion: reduce) {
    .alert-naik-enter-active, .alert-naik-leave-active { transition: opacity .2s; }
    .alert-naik-enter-from, .alert-naik-leave-to { transform: none; }
}
</style>
