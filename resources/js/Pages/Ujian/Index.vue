<script setup>
// Ujian (ibu bapa): kertas keputusan setiap ujian, ujian akan datang dan latihan yang dibuka. Data: ExamController@index
import HalamanIbuBapa from '../../Components/HalamanIbuBapa.vue'
import IkonWarna from '../../Components/IkonWarna.vue'
import NomborAnak from '../../Components/NomborAnak.vue'
import PilihAnak from '../../Components/PilihAnak.vue'
import KertasUjian from './KertasUjian.vue'
import KadUjianDatang from './KadUjianDatang.vue'
import { warnaUjian } from '../../ikon/warna.js'
import { namaPendek } from '../../composables/kelas.js'
import { useAnakDipilih } from '../../composables/useAnakDipilih.js'
import { useIsMobile } from '../../composables/useIsMobile.js'

const props = defineProps({
    anak: { type: Array, required: true }, // [{ daftar_id, nama, kelas, ujian: [{ nama, tarikh, purata, subjek }], akanDatang: [{ id, nama, subjek, tarikh, masa, nota }] }]
    latihan: { type: Array, required: true }, // [{ id, judul, subjek, tingkatan, deskripsi, durasi_menit, soalan }]
})

const telefon = useIsMobile()
const { dipilih, semasa } = useAnakDipilih(() => props.anak)
</script>

<template>
    <HalamanIbuBapa tajuk="Ujian" :sub="semasa ? `${namaPendek(semasa.nama)}, ${semasa.kelas}` : ''">
        <template #kanan><NomborAnak v-model="dipilih" :anak="anak" /></template>

        <PilihAnak v-if="!telefon" v-model="dipilih" :anak="anak" class="mb-5" />

        <div :key="dipilih" class="grid items-start gap-4 md:grid-cols-2">
            <KertasUjian v-for="u in semasa?.ujian" :key="u.nama" :ujian="u" />
        </div>
        <div v-if="!semasa?.ujian.length" class="kad-kilat flex items-center gap-4 p-5">
            <IkonWarna :ikon="warnaUjian" class="shrink-0 text-[46px]" />
            <p><span class="block font-semibold">Belum ada keputusan</span><span class="text-sm">Markah keluar di sini selepas cikgu isi.</span></p>
        </div>

        <section v-if="semasa" :key="`datang-${dipilih}`" class="mt-7">
            <h2 class="mb-3 px-1 text-lg font-bold tracking-tight">Ujian akan datang</h2>
            <ul v-if="semasa.akanDatang.length" class="grid gap-3 md:grid-cols-2">
                <KadUjianDatang v-for="u in semasa.akanDatang" :key="u.id" :ujian="u" />
            </ul>
            <p v-else class="kad-kilat p-5 text-sm">Belum ada tarikh ujian untuk {{ semasa.kelas }}.</p>
        </section>

        <section v-if="latihan.length" class="mt-7">
            <h2 class="mb-3 px-1 text-lg font-bold tracking-tight">Latihan dibuka</h2>
            <ul class="grid gap-3 md:grid-cols-2">
                <li v-for="l in latihan" :key="l.id" class="kad-kilat p-5">
                    <h3 class="font-semibold leading-snug">{{ l.judul }}</h3>
                    <p class="text-sm">{{ [l.subjek, l.tingkatan].filter(Boolean).join(', ') }}</p>
                    <p v-if="l.deskripsi" class="mt-2 text-pretty text-sm text-[#5F5A75] dark:text-[#B4AFCA]">{{ l.deskripsi }}</p>
                    <p class="mt-2 text-sm font-medium tabular-nums">{{ l.soalan }} soalan, {{ l.durasi_menit }} minit</p>
                </li>
            </ul>
        </section>
    </HalamanIbuBapa>
</template>
