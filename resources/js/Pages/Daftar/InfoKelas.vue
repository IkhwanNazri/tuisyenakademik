<script setup>
import { computed } from 'vue'
import IkonWarna from './IkonWarna.vue'
import KadPilihan from './KadPilihan.vue'

// Satu kelas sahaja: kelas yang dipilih, pelajar baru atau lama, kemudian subjek.
const props = defineProps({
    kelas: { type: Object, required: true },
    form: { type: Object, required: true },
    ralat: { type: Object, required: true },
    lokasi: { type: Array, required: true },
    jenis: { type: String, default: '' },
})
defineEmits(['tukar'])

const harga = computed(() => [
    { label: 'Daftar (sekali)', nilai: props.kelas.pendaftaran },
    { label: 'Buku & modul', nilai: props.kelas.modul },
    { label: props.kelas.harga_subjek ? 'Satu subjek sebulan' : 'Sebulan', nilai: props.kelas.yuran },
].slice(props.form.bayaran === 'lama' ? 1 : 0)) // pelajar lama tiada yuran daftar
const subjek = computed(() => Object.values(props.kelas.jadual ?? {}).flat())
const pilihan = computed(() => props.kelas.pilih_subjek || props.kelas.subjek_bebas)
// Kad jadual: satu kumpulan biasa, atau satu bagi setiap tingkatan jika waktunya berbeza
const kumpulan = computed(() => Object.entries(props.kelas.ikut_tingkatan ?? { '': props.kelas.jadual ?? {} }).map(([nama, jadual]) => ({
    nama,
    kad: Object.entries(jadual).flatMap(([hari, senarai]) => senarai.map((s, i) => ({ subjek: s, hari, masa: props.kelas.slot?.[i] ?? props.kelas.masa }))),
})))
// Bayar ikut subjek: waktu yang ditunjuk ikut tingkatan yang dipilih
const tingkatan = computed(() => props.kelas.tahap ?? Object.keys(props.kelas.ikut_tingkatan ?? {}))
const namaTahap = computed(() => (tingkatan.value[0]?.startsWith('Tahun') ? 'Tahun' : 'Tingkatan'))
const kadSubjek = computed(() => (props.kelas.ikut_tingkatan ? kumpulan.value.find((g) => g.nama === props.form.tingkatan)?.kad : kumpulan.value[0]?.kad) ?? [])
const ralatSubjek = computed(() => Object.entries(props.ralat).find(([kunci]) => kunci.startsWith('subjek'))?.[1])
const penuh = computed(() => props.form.subjek.length >= props.kelas.pilih_subjek)

// Jumlah penuh, sama dengan kiraan pada Index.vue dan server
const jumlah = computed(() => props.kelas.jumlah
    + Math.max(0, props.form.subjek.length - 1) * (props.kelas.harga_subjek ?? 0)
    - (props.form.bayaran === 'lama' ? props.kelas.pendaftaran : 0))
const minimum = computed(() => Math.ceil(jumlah.value * 50) / 100)
const baki = computed(() => Math.max(0, Math.round((jumlah.value - (Number(props.form.amaun) || 0)) * 100) / 100))
</script>

<template>
    <div>
        <section class="kaca squircle [--jejari:24px] p-4" aria-label="Kelas dipilih">
            <div class="flex items-center gap-3">
                <IkonWarna :nama="kelas.nama" class="size-11 shrink-0" />
                <div class="min-w-0 flex-1">
                    <h2 class="text-xl font-bold leading-tight">{{ kelas.nama }}</h2>
                    <p class="mt-0.5 text-[.9375rem] leading-snug text-[#51477A]">{{ kelas.hari.join(' & ') }}<br>{{ kelas.masa }}</p>
                </div>
                <button type="button" class="tukar squircle [--jejari:14px] min-h-11 shrink-0 self-start px-4 font-semibold text-white" @click="$emit('tukar')">Tukar</button>
            </div>
            <dl class="mt-3 grid auto-cols-fr grid-flow-col gap-2 text-center">
                <div v-for="h in harga" :key="h.label" class="harga squircle [--jejari:14px] flex flex-col-reverse justify-end px-1 py-2.5 text-white">
                    <dt class="text-[.8125rem] leading-snug text-[#EDE5FF]">{{ h.label }}</dt>
                    <dd class="text-lg font-bold leading-tight">RM{{ h.nilai }}</dd>
                </div>
            </dl>
            <p class="mt-3 text-[.875rem] leading-snug text-[#51477A]">Lokasi: {{ lokasi.join(', ') }}</p>
        </section>

       <fieldset v-if="!jenis && kelas.pendaftaran > 0" class="mt-5">
            <legend class="mb-2.5 text-[1.0625rem] font-bold leading-snug">Anak anda pelajar baru atau lama?</legend>
            <div class="grid grid-cols-2 gap-2.5">
                <KadPilihan v-model="form.bayaran" nama="bayaran" nilai="penuh">
                    <span class="flex w-full flex-col items-start self-start">
                        <span class="rounded-full bg-[#43209C] px-2.5 py-0.5 text-sm font-semibold text-white">Pelajar baru</span>
                        <span class="mt-1.5 text-2xl font-bold leading-tight">RM{{ kelas.jumlah }}</span>
                        <span class="text-sm leading-snug">Modul & yuran pertama termasuk</span>
                    </span>
                </KadPilihan>
                <KadPilihan v-model="form.bayaran" nama="bayaran" nilai="lama">
                    <span class="flex w-full flex-col items-start self-start">
                        <span class="rounded-full bg-green-700 px-2.5 py-0.5 text-sm font-semibold text-white">Pelajar lama</span>
                        <span class="mt-1.5 text-2xl font-bold leading-tight">RM{{ kelas.jumlah - kelas.pendaftaran }}</span>
                        <span class="text-sm leading-snug">Modul & yuran pertama, tiada yuran daftar</span>
                    </span>
                </KadPilihan>
            </div>
        </fieldset>

        <fieldset v-if="tingkatan.length" class="mt-5">
            <legend class="mb-2.5 text-[1.0625rem] font-bold leading-snug">Anak anda {{ namaTahap }} berapa?</legend>
            <p v-if="ralat.tingkatan" role="alert" tabindex="-1" class="mb-2.5 font-medium text-[#B3243F] outline-none">{{ ralat.tingkatan }}</p>
            <div class="grid grid-cols-2 gap-2.5">
                <KadPilihan v-for="t in tingkatan" :key="t" v-model="form.tingkatan" nama="tingkatan" :nilai="t">
                    <span class="text-lg font-bold leading-tight">{{ t }}</span>
                </KadPilihan>
            </div>
        </fieldset>

        <fieldset v-if="kelas.harga_subjek && kadSubjek.length" class="mt-5">
            <legend class="mb-2.5 text-[1.0625rem] font-bold leading-snug">Pilih subjek (RM{{ kelas.harga_subjek }} sebulan setiap satu)</legend>
            <p v-if="ralatSubjek" role="alert" tabindex="-1" class="mb-2.5 font-medium text-[#B3243F] outline-none">{{ ralatSubjek }}</p>
            <div class="grid grid-cols-2 gap-2.5">
                <label v-for="k in kadSubjek" :key="k.subjek" class="pilih squircle [--jejari:20px] relative flex cursor-pointer flex-col p-3.5" :class="{ subjek: form.subjek.includes(k.subjek) }">
                    <input v-model="form.subjek" type="checkbox" :value="k.subjek" class="absolute right-3 top-3 size-6 rounded-md border-2 border-[#43209C] text-[#43209C] focus:ring-[#43209C]">
                    <IkonWarna :nama="k.subjek" class="size-9" />
                    <span class="mt-2 font-bold leading-tight">{{ k.subjek }}</span>
                    <span class="mt-1 text-sm leading-snug">{{ k.hari }}<br>{{ k.masa }}</span>
                </label>
            </div>
        </fieldset>

      <fieldset v-else-if="pilihan && !kelas.harga_subjek" class="mt-5">
    <legend class="mb-2.5 text-[1.0625rem] font-bold leading-snug">{{ kelas.subjek_bebas ? 'Pilih subjek yang anak nak belajar' : `Pilih ${kelas.pilih_subjek} subjek` }}</legend>
            <p v-if="ralatSubjek" role="alert" tabindex="-1" class="mb-2.5 font-medium text-[#B3243F] outline-none">{{ ralatSubjek }}</p>
            <div class="grid grid-cols-2 gap-2.5">
                <KadPilihan v-for="s in subjek" :key="s" v-model="form.subjek" nama="subjek" :nilai="s" :disabled="penuh && !form.subjek.includes(s)">
                    <IkonWarna :nama="s" class="size-8 shrink-0 max-[359px]:size-6" />
                    <span class="min-w-0 font-semibold leading-tight max-[359px]:text-[.9375rem]">{{ s }}</span>
                </KadPilihan>
            </div>
        </fieldset>

        <section v-for="g in (pilihan ? [] : kumpulan)" :key="g.nama" class="mt-5">
            <h3 class="mb-2.5 text-[1.0625rem] font-bold leading-snug">{{ g.nama ? `Jadual ${g.nama}` : 'Subjek dan waktu' }}</h3>
            <ul class="grid grid-cols-2 gap-2.5">
                <li v-for="k in g.kad" :key="k.subjek" class="subjek squircle [--jejari:20px] flex flex-col p-3.5">
                    <IkonWarna :nama="k.subjek" class="size-9" />
                    <span class="mt-2 font-bold leading-tight">{{ k.subjek }}</span>
                    <span class="mt-1 text-sm leading-snug">{{ k.hari }}<br>{{ k.masa }}</span>
                </li>
            </ul>
        </section>

        <fieldset class="mt-5">
            <legend class="mb-2.5 text-[1.0625rem] font-bold leading-snug">Cara bayaran</legend>
            <div class="grid grid-cols-2 gap-2.5">
                <KadPilihan v-model="form.cara" nama="cara" nilai="penuh">
                    <span class="font-bold leading-tight">Bayar penuh<br><span class="text-sm font-medium">RM{{ jumlah }}</span></span>
                </KadPilihan>
                <KadPilihan v-model="form.cara" nama="cara" nilai="sebahagian">
                    <span class="font-bold leading-tight">Bayar sebahagian<br><span class="text-sm font-medium">Dari RM{{ minimum }}</span></span>
                </KadPilihan>
            </div>
            <div v-if="form.cara === 'sebahagian'" class="mt-3">
                <label for="amaun" class="mb-1.5 block font-semibold">Jumlah dibayar sekarang (RM)</label>
                <input id="amaun" v-model="form.amaun" type="number" inputmode="decimal" step="0.01" :min="minimum" :max="jumlah" :placeholder="String(minimum)"
                    :aria-invalid="Boolean(ralat.amaun)" class="kaca squircle [--jejari:18px] h-14 w-full border-0 px-4 text-xl font-bold focus:ring-0" :class="{ 'kaca--ralat': ralat.amaun }">
                <p v-if="ralat.amaun" role="alert" class="mt-2 font-medium text-[#B3243F]">{{ ralat.amaun }}</p>
                <p v-else class="mt-2 text-[#51477A]">Baki <strong>RM{{ baki }}</strong> wajib dibayar kemudian dalam akaun anda.</p>
            </div>
        </fieldset>
    </div>
</template>

<style scoped>
/* Glossy: separuh atas lebih terang, kilat di tepi atas, tepi bawah lebih dalam */
.subjek {
    background: linear-gradient(180deg, #FFF0A3 0%, #FFDF55 46%, #FFCF22 54%, #FFC400 100%);
    box-shadow: inset 0 2px 0 rgba(255, 255, 255, .9), inset 0 -4px 6px rgba(181, 116, 0, .35), 0 10px 18px -10px rgba(190, 125, 0, .8);
}
.pilih { background: #fff; box-shadow: inset 0 0 0 2px #D2C7EE; }
.pilih.subjek { background: linear-gradient(180deg, #FFF0A3 0%, #FFDF55 46%, #FFCF22 54%, #FFC400 100%); box-shadow: inset 0 2px 0 rgba(255, 255, 255, .9), inset 0 -4px 6px rgba(181, 116, 0, .35), 0 10px 18px -10px rgba(190, 125, 0, .8); }
.harga {
    background: linear-gradient(180deg, #8C63EE 0%, #6A3CD4 46%, #5526C2 54%, #43189F 100%);
    box-shadow: inset 0 2px 0 rgba(255, 255, 255, .45), inset 0 -4px 6px rgba(20, 0, 80, .4), 0 10px 18px -10px rgba(45, 16, 120, .85);
}
.tukar {
    background: linear-gradient(180deg, #FF7B7B 0%, #F0404A 46%, #DE222F 54%, #BE101F 100%);
    box-shadow: inset 0 2px 0 rgba(255, 255, 255, .5), inset 0 -4px 6px rgba(100, 0, 10, .4), 0 10px 18px -10px rgba(160, 10, 25, .85);
    transition: transform .12s ease-out;
}
.tukar:active { transform: scale(.94); }
.tukar:focus-visible { outline: 3px solid #43209C; outline-offset: 2px; }
/* Garisan ikon kekal ungu; isi putih supaya nampak atas kad kuning */
.subjek :deep(svg) { fill: #fff; }
@media (prefers-reduced-motion: reduce) { .tukar:active { transform: none; } }
</style>
