<script setup>
/**
 * Alert kelas untuk ibu bapa:
 * - kad timbul di atas nav bawah sehingga ditekan "Faham"
 * - senarai penuh dibuka dari loceng: window.dispatchEvent(new Event('buka-alert'))
 */
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { faBell } from '@fortawesome/free-solid-svg-icons'
import IkonHias from './IkonHias.vue'
import { useAlertKelas } from '../composables/useAlertKelas.js'
import { bilaKelas } from '../composables/kelas.js'

const { senarai, belumBaca, baca, bacaSemua } = useAlertKelas()
const terkini = computed(() => belumBaca.value[0])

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
            <div v-if="terkini" :key="terkini.kunci" role="status" class="alert-kelas fixed inset-x-3 bottom-[124px] z-[60] mx-auto flex max-w-md items-center gap-3 p-3 text-[#29233F] dark:text-[#EEEBFA] md:bottom-6 md:left-auto md:right-6 md:mx-0 md:w-[420px]">
                <IkonHias :ikon="faBell" tema="kuning" :saiz="48" />
                <div class="min-w-0 flex-1">
                    <p class="font-semibold">{{ terkini.kelas }}, {{ bilaKelas(terkini) }}</p>
                    <p class="text-sm">{{ terkini.topik }}, {{ terkini.masa }}</p>
                </div>
                <button type="button" class="h-11 shrink-0 rounded-full bg-purple-900 px-5 text-sm font-semibold text-white active:scale-[.96] dark:bg-violet-600" @click="baca([terkini.kunci])">Faham</button>
            </div>
        </Transition>

        <dialog ref="helaian" class="helaian-qr" aria-labelledby="tajuk-alert" @click="tekanLuar">
            <div class="p-6">
                <h2 id="tajuk-alert" class="text-xl font-semibold">Notis kelas</h2>
                <p v-if="!senarai.length" class="py-8 text-center text-[#6B6680] dark:text-[#A9A4C0]">Tiada notis buat masa ini.</p>
                <ul v-else class="mt-3 divide-y divide-[#EEEAF6] dark:divide-white/10">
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
.alert-naik-enter-from, .alert-naik-leave-to { opacity: 0; transform: translateY(60px) scale(.94); }
@media (prefers-reduced-motion: reduce) {
    .alert-naik-enter-active, .alert-naik-leave-active { transition: opacity .2s; }
    .alert-naik-enter-from, .alert-naik-leave-to { transform: none; }
}
</style>
