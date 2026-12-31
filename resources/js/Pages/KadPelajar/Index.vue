<script setup>
/**
 * Pilih kelas dan pelajar, kemudian cetak: 10 kad (2 x 5) pada satu helai A4.
 * Data: Admin\KadPelajarController
 */
import { computed, ref, watch } from 'vue'
import { Head } from '@inertiajs/vue3'
import { faPrint } from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import AppLayout from '../../Layouts/AppLayout.vue'
import KadPelajar from './KadPelajar.vue'

const props = defineProps({ pelajar: { type: Array, required: true } }) // [{ id, nama, kelas }]

const KAD_SEHELAI = 10

const kelas = ref('') // kosong = semua kelas
const cari = ref('')
const dipilih = ref([]) // id pelajar

const senaraiKelas = computed(() => [...new Set(props.pelajar.map((p) => p.kelas).filter(Boolean))])
const dalamKelas = computed(() => props.pelajar.filter((p) => !kelas.value || p.kelas === kelas.value))
const senarai = computed(() => dalamKelas.value.filter((p) => p.nama.toLowerCase().includes(cari.value.trim().toLowerCase())))

// Tukar kelas = pilih semua pelajar kelas itu
watch(kelas, () => { dipilih.value = dalamKelas.value.map((p) => p.id) }, { immediate: true })

const kad = computed(() => props.pelajar.filter((p) => dipilih.value.includes(p.id)))
const helaian = computed(() => Array.from(
    { length: Math.ceil(kad.value.length / KAD_SEHELAI) },
    (_, i) => kad.value.slice(i * KAD_SEHELAI, (i + 1) * KAD_SEHELAI),
))

const semuaDipilih = computed(() => senarai.value.length > 0 && senarai.value.every((p) => dipilih.value.includes(p.id)))
const togolSemua = () => {
    const id = senarai.value.map((p) => p.id)
    const lain = dipilih.value.filter((d) => !id.includes(d))
    dipilih.value = semuaDipilih.value ? lain : [...lain, ...id]
}

const cetak = () => window.print()
const input = 'h-12 w-full rounded-2xl border-0 bg-[#F3EFFA] px-4 text-base focus:ring-2 focus:ring-violet-500 dark:bg-[#232033]'
</script>

<template>
    <Head title="Kad pelajar" />

    <AppLayout title="Kad pelajar">
        <div class="grid items-start gap-5 text-[#2A2440] dark:text-[#EEEBFA] xl:grid-cols-[360px_minmax(0,1fr)]">
            <!-- PILIHAN -->
            <section class="kad-kaca space-y-4 p-5">
                <div>
                    <label for="kelas" class="mb-1.5 block text-sm font-semibold">Kelas</label>
                    <select id="kelas" v-model="kelas" :class="input">
                        <option value="">Semua kelas</option>
                        <option v-for="k in senaraiKelas" :key="k" :value="k">{{ k }}</option>
                    </select>
                </div>
                <input v-model="cari" type="search" placeholder="Cari nama pelajar" aria-label="Cari nama pelajar" :class="input">

                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium">{{ kad.length }} kad dipilih</p>
                    <button type="button" class="h-11 text-sm font-semibold text-purple-800 underline underline-offset-4 dark:text-purple-300" @click="togolSemua">
                        {{ semuaDipilih ? 'Buang semua' : 'Pilih semua' }}
                    </button>
                </div>

                <ul class="max-h-[40vh] space-y-1 overflow-y-auto">
                    <li v-for="p in senarai" :key="p.id">
                        <label class="flex min-h-12 cursor-pointer items-center gap-3 rounded-2xl px-3 py-2 hover:bg-[#F3EFFA] dark:hover:bg-white/5">
                            <input v-model="dipilih" type="checkbox" :value="p.id" class="size-5 rounded-md border-[#C9BFE8] text-purple-800 focus:ring-violet-500">
                            <span class="min-w-0">
                                <span class="block break-words font-medium">{{ p.nama }}</span>
                                <span class="block text-sm text-[#6B6680] dark:text-[#A9A4C0]">{{ p.kelas || 'Tiada kelas' }}</span>
                            </span>
                        </label>
                    </li>
                    <li v-if="!senarai.length" class="py-6 text-center text-sm text-[#6B6680] dark:text-[#A9A4C0]">Tiada pelajar.</li>
                </ul>

                <button
                    type="button" :disabled="!kad.length"
                    class="flex h-12 w-full items-center justify-center gap-2 rounded-full bg-purple-900 font-semibold text-white active:scale-[.98] disabled:opacity-50 dark:bg-violet-600"
                    @click="cetak"
                >
                    <FontAwesomeIcon :icon="faPrint" aria-hidden="true" />
                    Cetak {{ helaian.length }} helai A4
                </button>
                <p class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">Dalam tetapan pencetak: skala 100% dan hidupkan "Background graphics".</p>
            </section>

            <!-- PRATONTON -->
            <section aria-label="Pratonton kad" class="tanpa-skrol flex flex-wrap justify-center gap-4 overflow-x-auto xl:justify-start">
                <KadPelajar v-for="p in kad" :key="p.id" :pelajar="p" class="pratonton" />
            </section>
        </div>

        <!-- Hanya muncul semasa mencetak -->
        <Teleport to="body">
            <div class="helaian-cetak" aria-hidden="true">
                <div v-for="(muka, i) in helaian" :key="i" class="muka">
                    <KadPelajar v-for="p in muka" :key="p.id" :pelajar="p" />
                </div>
            </div>
        </Teleport>
    </AppLayout>
</template>

<style>
.helaian-cetak { display: none; }

@page { size: A4 portrait; margin: 0; }
@media print {
    /* Hanya di page ini: sorok aplikasi, tinggalkan kad */
    body:has(> .helaian-cetak) > *:not(.helaian-cetak) { display: none !important; }
    body:has(> .helaian-cetak) { margin: 0; background: #fff; }
    .helaian-cetak { display: block; }
    .helaian-cetak .muka {
        display: grid;
        grid-template-columns: repeat(2, 85.6mm);
        grid-auto-rows: 54mm;
        gap: 2mm 4mm;
        justify-content: center;
        align-content: start;
        height: 296mm;
        padding-top: 9mm;
        break-after: page;
    }
    .helaian-cetak .muka:last-child { break-after: auto; }
}
</style>

<style scoped>
/* Telefon kecil: kecilkan pratonton supaya muat. Saiz cetakan tidak berubah. */
@media (max-width: 380px) { .pratonton { zoom: .82; } }
.pratonton { box-shadow: 0 14px 28px -18px rgba(35, 37, 107, .55); }
</style>
