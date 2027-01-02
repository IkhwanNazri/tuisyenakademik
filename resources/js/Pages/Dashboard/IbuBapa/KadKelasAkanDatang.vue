<script setup>
// Kelas seterusnya bagi anak yang dipilih (atau guru). Butang Peringatan simpan kelas ke kalendar telefon.
import { computed, ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import { ikonLoceng, ikonKalendar, ikonKelas, ikonTanda } from '../../../ikon/biskit.js'
import Ikon from '../../../Components/Ikon.vue'
import IkonHias from '../../../Components/IkonHias.vue'
import { bilaKelas, jadualMingguan, simpanKeKalendar } from '../../../composables/kelas.js'

const props = defineProps({
    kelas: { type: Object, default: null }, // { kelas, tarikh, masa, topik, nota, diingatkan }
    nama: { type: String, required: true },
    urlJadual: { type: String, default: '/user/jadual' },
    acara: { type: Array, default: () => [] }, // ada = butang ingatkan semua kelas
})

const semua = computed(() => props.kelas && jadualMingguan(props.acara, props.kelas.kelas))
const ingatkanSemua = () => simpanKeKalendar(semua.value.kelas, props.nama, semua.value.hari)

const disimpan = ref(false)
const ingatkan = () => {
    simpanKeKalendar(props.kelas, props.nama)
    disimpan.value = true
}
</script>

<template>
    <section>
        <div class="mb-2 flex items-center justify-between">
            <h2 class="text-lg font-semibold">Kelas akan datang</h2>
            <Link :href="urlJadual" class="py-2 text-sm font-semibold text-purple-800 dark:text-purple-300">Lihat semua</Link>
        </div>
        <div v-if="kelas" class="kad-datang flex flex-wrap items-center gap-x-4 gap-y-3 p-4">

            <div class="min-w-[9rem] flex-1">
                <p class="font-semibold">{{ kelas.kelas }}</p>
                <p v-if="kelas.topik" class="text-sm">{{ kelas.topik }}</p>
                <p class="mt-0.5 flex items-center gap-2 text-sm font-medium"><Ikon :ikon="ikonKalendar" class="text-purple-700 dark:text-purple-300" /><span class="first-letter:uppercase">{{ bilaKelas(kelas) }}, {{ kelas.masa }}</span></p>
                <p v-if="kelas.nota" class="mt-1 text-sm text-[#6B6680] dark:text-[#A9A4C0]">{{ kelas.nota }}</p>
            </div>
            <button type="button" data-tour="peringatan" class="flex h-11 w-full items-center justify-center gap-2 rounded-full bg-white px-5 sm:w-auto text-sm font-semibold text-purple-900 shadow-[0_8px_18px_-10px_rgba(60,35,130,.6)] active:scale-[.96] dark:bg-white/10 dark:text-purple-200" @click="ingatkan">
                <Ikon :ikon="disimpan ? ikonTanda : ikonLoceng" />{{ disimpan ? 'Dibuka' : 'Peringatan' }}
            </button>
            <button v-if="semua" type="button" class="flex h-11 w-full items-center justify-center gap-2 rounded-full bg-purple-900 px-5 text-sm font-semibold text-white active:scale-[.96] dark:bg-violet-600" @click="ingatkanSemua">
                <Ikon :ikon="ikonKalendar" />Ingatkan semua kelas
            </button>
        </div>
        <p v-else class="kad-datang p-5 text-sm">Tiada kelas dalam jadual.</p>
    </section>
</template>

<style scoped>
.kad-datang { border-radius: 28px; background: linear-gradient(100deg, #E4D5FB, #F4EEFE); }
.dark .kad-datang { background: linear-gradient(100deg, #33265A, #1F1B33); }
@supports (corner-shape: squircle) { .kad-datang { border-radius: 50px; corner-shape: squircle; } }
</style>
