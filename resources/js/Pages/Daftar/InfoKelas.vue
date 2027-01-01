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
})
defineEmits(['tukar'])

const subjek = computed(() => Object.values(props.kelas.jadual ?? {}).flat())
const ralatSubjek = computed(() => Object.entries(props.ralat).find(([kunci]) => kunci.startsWith('subjek'))?.[1])
const penuh = computed(() => props.form.subjek.length >= props.kelas.pilih_subjek) // subjek_bebas: tiada had
</script>

<template>
    <div>
        <section class="kaca squircle [--jejari:22px]" aria-label="Kelas dipilih">
            <div class="flex items-center gap-3 px-3.5 py-3">
                <IkonWarna :nama="kelas.nama" class="size-9 shrink-0" />
                <div class="min-w-0 flex-1">
                    <h2 class="text-lg font-bold leading-tight">{{ kelas.nama }}</h2>
                    <p class="mt-0.5 text-[.9375rem] leading-snug text-[#51477A]">{{ [kelas.hari.join(' & '), kelas.masa].filter(Boolean).join(', ') }}</p>
                </div>
                <button type="button" class="min-h-11 shrink-0 px-1 font-semibold text-[#43209C] underline underline-offset-4" @click="$emit('tukar')">Tukar</button>
            </div>
            <details class="info">
                <summary class="squircle [--jejari:16px] mx-2 mb-2 flex min-h-11 cursor-pointer items-center justify-between bg-[#43209C]/[.07] px-3 text-[.9375rem] font-medium">
                    Lihat jadual, yuran dan lokasi
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="anak-panah size-5" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
                </summary>
                <dl class="space-y-2 px-3.5 pb-4 pt-1 text-[.9375rem]">
                    <div v-for="(senarai, hari) in kelas.jadual" :key="hari" class="flex justify-between gap-4"><dt class="text-[#51477A]">{{ hari }}</dt><dd class="text-right font-medium">{{ senarai.join(' & ') }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-[#51477A]">Pendaftaran (sekali sahaja)</dt><dd class="font-medium">RM{{ kelas.pendaftaran }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-[#51477A]">Buku & modul</dt><dd class="font-medium">RM{{ kelas.modul }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-[#51477A]">Yuran bulanan</dt><dd class="font-medium">RM{{ kelas.yuran }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-[#51477A]">Lokasi</dt><dd class="text-right font-medium">{{ lokasi.join(', ') }}</dd></div>
                </dl>
            </details>
        </section>

        <fieldset v-if="kelas.pendaftaran > 0" class="mt-5">
            <legend class="mb-2.5 text-[1.0625rem] font-bold leading-snug">Anak anda pelajar baru atau lama?</legend>
            <div class="grid grid-cols-2 gap-2.5">
                <KadPilihan v-model="form.bayaran" nama="bayaran" nilai="penuh">
                    <span class="flex w-full flex-col items-start self-start">
                        <span class="rounded-full bg-[#43209C] px-2.5 py-0.5 text-sm font-semibold text-white">Pelajar baru</span>
                        <span class="mt-1.5 text-2xl font-bold leading-tight">RM{{ kelas.jumlah }}</span>
                        <span class="text-sm leading-snug">Modul & yuran pertama termasuk</span>
                    </span>
                </KadPilihan>
                <KadPilihan v-model="form.bayaran" nama="bayaran" nilai="pendaftaran">
                    <span class="flex w-full flex-col items-start self-start">
                        <span class="rounded-full bg-green-700 px-2.5 py-0.5 text-sm font-semibold text-white">Pelajar lama</span>
                        <span class="mt-1.5 text-2xl font-bold leading-tight">RM{{ kelas.pendaftaran }}</span>
                        <span class="text-sm leading-snug">Modul & yuran bayar kemudian</span>
                    </span>
                </KadPilihan>
            </div>
        </fieldset>

        <fieldset v-if="(kelas.pilih_subjek || kelas.subjek_bebas) && form.bayaran !== 'pendaftaran'" class="mt-5">
            <legend class="mb-2.5 text-[1.0625rem] font-bold leading-snug">{{ kelas.subjek_bebas ? 'Pilih subjek yang anak nak belajar' : `Pilih ${kelas.pilih_subjek} subjek` }}</legend>
            <p v-if="ralatSubjek" role="alert" tabindex="-1" class="mb-2.5 font-medium text-[#B3243F] outline-none">{{ ralatSubjek }}</p>
            <div class="grid grid-cols-2 gap-2.5">
                <KadPilihan v-for="s in subjek" :key="s" v-model="form.subjek" nama="subjek" :nilai="s" :disabled="penuh && !form.subjek.includes(s)">
                    <IkonWarna :nama="s" class="size-8 shrink-0 max-[359px]:size-6" />
                    <span class="min-w-0 font-semibold leading-tight max-[359px]:text-[.9375rem]">{{ s }}</span>
                </KadPilihan>
            </div>
        </fieldset>
    </div>
</template>

<style scoped>
.info summary { list-style: none; }
.info summary::-webkit-details-marker { display: none; }
.info summary:focus-visible { outline: 3px solid #43209C; outline-offset: -3px; }
.anak-panah { transition: transform .2s ease; }
.info[open] .anak-panah { transform: rotate(180deg); }
@media (prefers-reduced-motion: reduce) { .anak-panah { transition: none; } }
</style>
