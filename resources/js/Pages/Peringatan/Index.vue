<script setup>
/**
 * Peringatan kelas. "Hantar" membuka senarai ibu bapa; satu tekan menghantar kepada semua:
 *  1. alert di dashboard ibu bapa
 *  2. email
 *  3. WhatsApp, jika config/whatsapp.php sudah diisi. Jika belum, link WhatsApp manual masih ada.
 */
import { computed, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import HalamanCrud from '../../Components/HalamanCrud.vue'
import PautanWasap from '../../Components/PautanWasap.vue'
import StatusHantar from '../../Components/StatusHantar.vue'
import { useTungguHantar } from '../../composables/useTungguHantar.js'

const props = defineProps({
    senarai: Object, tapis: Object, jumlah: Object, senaraiKelas: Array,
    belumDihantar: Array, // peringatan akan datang yang belum dihantar
    saluran: Array,       // ['emel'] atau ['emel', 'wasap']
    adaPush: Boolean,     // notification kepada ibu bapa yang menghidupkannya
    emelUjian: String,
})

const ringkasan = computed(() => [
    { label: 'Jumlah peringatan', nilai: props.jumlah.semua },
    { label: 'Akan datang', nilai: props.jumlah.akanDatang },
])
const lajur = [
    { kunci: 'kelas', label: 'Kelas' },
    { kunci: 'gambar', label: 'Banner' },
    { kunci: 'tarikh', label: 'Tarikh' },
    { kunci: 'dihantar', label: 'Dihantar' },
]
const medan = computed(() => [
    { kunci: 'kelas', label: 'Kelas', wajib: true, pilihan: props.senaraiKelas.map((k) => ({ nilai: k.nama, label: `${k.nama} (${k.masa})` })) },
    { kunci: 'topik', label: 'Topik (contoh: Bab 5: Sistem pernafasan)', wajib: true },
    { kunci: 'tarikh', label: 'Tarikh', jenis: 'date', wajib: true },
    { kunci: 'mula', label: 'Masa mula', jenis: 'time', separuh: true },
    { kunci: 'tamat', label: 'Masa tamat', jenis: 'time', separuh: true, bantuan: 'Kosongkan jika ikut jadual biasa kelas.' },
    { kunci: 'nota', label: 'Nota (contoh: Bawa buku latihan)' },
    { kunci: 'hantar_pada', label: 'Hantar notification pada', jenis: 'datetime-local', bantuan: 'Kosongkan jika mahu tekan Hantar sendiri.' },
    { kunci: 'gambar', label: 'Banner', jenis: 'gambar', bantuan: 'Tidak wajib. Jika kosong, sistem buat banner dengan nama kelas, tarikh dan masa.' },
])

// ---------- Hantar ----------
const wasapAuto = computed(() => props.saluran.includes('wasap'))
const cara = computed(() => ['email', wasapAuto.value && 'WhatsApp', props.adaPush && 'notification app'].filter(Boolean).join(', '))

const semuaHantaran = (baris) => baris.penerima.flatMap((p) => p.hantaran)
const bil = (baris, status) => semuaHantaran(baris).filter((h) => h.status === status).length
useTungguHantar(() => props.senarai.data.some((b) => bil(b, 'menunggu')), ['senarai'])

const menghantar = ref(false)
const pos = (url) => router.post(url, {}, {
    preserveScroll: true,
    onStart: () => { menghantar.value = true },
    onFinish: () => { menghantar.value = false },
})
const hantarSemua = () => {
    const senarai = props.belumDihantar.map((p) => `- ${p.kelas}: ${p.topik}`).join('\n')
    if (confirm(`Hantar ${cara.value} kepada semua ibu bapa kelas ini?\n\n${senarai}`)) pos('/panel/peringatan/hantar-semua')
}

const ingatkan = (baris) => {
    if (confirm(`Hantar ${cara.value} kepada ${baris.penerima.length} ibu bapa ${baris.kelas}?\n\n${baris.topik}, ${baris.tarikh}, ${baris.masa}`)) pos(`/panel/peringatan/${baris.id}/ingatkan`)
}

// Sudah semua dapat = tiada apa untuk dihantar lagi
const selesai = (baris) => baris.dihantar && !bil(baris, 'gagal')
    && baris.penerima.every((p) => props.saluran.every((s) => p.hantaran.some((h) => h.saluran === s && h.status === 'dihantar')))
const teksHantar = (baris) => {
    if (menghantar.value || bil(baris, 'menunggu')) return 'Sedang dihantar...'
    if (bil(baris, 'gagal')) return 'Cuba semula yang gagal'
    return selesai(baris) ? 'Semua sudah dihantar' : `Hantar kepada semua (${baris.penerima.length})`
}

// ---------- Helaian ibu bapa ----------
const helaian = ref(null)
const idDipilih = ref(null) // id sahaja, supaya status dalam helaian ikut data terbaru
const dipilih = computed(() => props.senarai.data.find((b) => b.id === idDipilih.value))
const buka = (baris) => {
    idDipilih.value = baris.id
    helaian.value.showModal()
}
const tekanLuar = (e) => {
    if (e.target === helaian.value) helaian.value.close()
}
</script>

<template>
    <HalamanCrud tajuk="Peringatan kelas" url="/panel/peringatan" petunjuk-cari="Cari kelas atau topik..." :senarai="senarai" :tapis="tapis" :ringkasan="ringkasan" :lajur="lajur" :medan="medan">
        <template v-if="belumDihantar.length" #atas>
            <section class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-white p-5 ring-1 ring-[#EEEAF6] dark:bg-[#1A1826] dark:ring-white/[.06]">
                <div>
                    <h3 class="text-base font-semibold">{{ belumDihantar.length }} peringatan belum dihantar</h3>
                    <p class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">Ibu bapa akan terima {{ cara }}.</p>
                    <p v-if="emelUjian" class="text-sm font-medium text-amber-700 dark:text-amber-400">Mod ujian: semua email pergi ke {{ emelUjian }}</p>
                </div>
                <button type="button" :disabled="menghantar" class="h-12 w-full rounded-full bg-purple-900 px-6 font-semibold text-white hover:bg-purple-800 active:scale-[.98] disabled:opacity-50 sm:w-auto" @click="hantarSemua">Hantar semua</button>
            </section>
        </template>

        <template #sel-kelas="{ baris }"><p class="font-semibold text-purple-800 dark:text-purple-300">{{ baris.kelas }}</p><p class="text-xs text-gray-500">{{ baris.topik }}</p></template>
        <template #sel-tarikh="{ baris }"><p>{{ baris.tarikh }}</p><p class="text-xs" :class="baris.masaLengkap ? 'text-gray-500' : 'font-semibold text-red-600'">{{ baris.masa }}<template v-if="!baris.masaLengkap"> (tiada am/pm, tekan Edit)</template></p></template>
        <template #sel-gambar="{ baris }"><img :src="baris.gambar" alt="" loading="lazy" class="aspect-[1200/630] w-28 min-w-28 rounded-lg object-cover"></template>
        <template #sel-dihantar="{ baris }">
            <p>{{ baris.dihantar ?? (baris.dijadualkan ? `Dijadualkan ${baris.dijadualkan}` : 'Belum') }}</p>
            <p v-if="semuaHantaran(baris).length" class="text-xs text-gray-500">
                {{ bil(baris, 'dihantar') }} mesej dihantar<span v-if="bil(baris, 'gagal')" class="font-semibold text-red-600">, {{ bil(baris, 'gagal') }} gagal</span>
            </p>
        </template>
        <template #tindakan="{ baris }">
            <button v-if="baris.masaLengkap" type="button" class="rounded-lg px-2.5 py-2 text-green-700 hover:bg-green-50 dark:text-green-400 dark:hover:bg-white/5" @click="buka(baris)">{{ baris.dihantar ? 'Status' : 'Hantar' }}</button>
            <button v-if="baris.masaLengkap && baris.penerima.length" type="button" :disabled="menghantar || bil(baris, 'menunggu') > 0" class="rounded-lg px-2.5 py-2 text-amber-700 hover:bg-amber-50 disabled:opacity-50 dark:text-amber-400 dark:hover:bg-white/5" @click="ingatkan(baris)">Ingatkan</button>
        </template>
    </HalamanCrud>

    <dialog ref="helaian" class="helaian-qr" aria-labelledby="tajuk-penerima" @click="tekanLuar">
        <div v-if="dipilih" class="p-6">
            <h2 id="tajuk-penerima" class="text-xl font-semibold">Ibu bapa {{ dipilih.kelas }}</h2>
            <p v-if="emelUjian" class="mt-1 text-sm font-medium text-amber-700 dark:text-amber-400">Mod ujian: semua email pergi ke {{ emelUjian }}</p>
            <p v-if="!dipilih.penerima.length" class="py-6">Belum ada pelajar dalam kelas ini.</p>
            <ul v-else class="mt-3 max-h-[42vh] divide-y divide-[#EEEAF6] overflow-y-auto dark:divide-white/10" aria-live="polite">
                <li v-for="p in dipilih.penerima" :key="p.id" class="flex items-center justify-between gap-3 py-2.5">
                    <span class="min-w-0"><span class="block break-words font-medium">{{ p.penjaga }}</span><span class="block text-sm text-[#6B6680] dark:text-[#A9A4C0]">{{ p.pelajar }}</span><StatusHantar :hantaran="p.hantaran" /></span>
                    <PautanWasap v-if="!wasapAuto" :href="p.wasap" label="WhatsApp" class="shrink-0 font-semibold" />
                </li>
            </ul>
            <button
                v-if="dipilih.penerima.length" type="button" :disabled="menghantar || selesai(dipilih) || bil(dipilih, 'menunggu') > 0"
                class="mt-4 h-14 w-full rounded-full bg-[#5B21B6] font-semibold text-white hover:bg-[#4C1597] active:scale-[.98] disabled:opacity-60"
                @click="pos(`/panel/peringatan/${dipilih.id}/hantar`)"
            >{{ teksHantar(dipilih) }}</button>
            <a v-if="!wasapAuto" :href="dipilih.wasapGroup" target="_blank" rel="noopener" class="mt-2 grid h-12 w-full place-items-center rounded-full font-semibold text-green-700 ring-1 ring-green-600/40 hover:bg-green-50 dark:text-green-400 dark:hover:bg-white/5">Hantar ke group WhatsApp</a>
            <button type="button" class="mt-2 h-12 w-full rounded-full bg-[#F3EFFA] font-semibold dark:bg-white/10" @click="helaian.close()">Tutup</button>
        </div>
    </dialog>
</template>
