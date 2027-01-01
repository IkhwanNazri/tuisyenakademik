<script setup>
import { nextTick, ref } from 'vue'
import InfoKelas from './InfoKelas.vue'
import JalurMinggu from './JalurMinggu.vue'

// Langkah 1: pilih kelas. Selepas dipilih (atau dari link satu kelas), kelas lain tidak dipaparkan.
const props = defineProps({
    form: { type: Object, required: true },
    ralat: { type: Object, required: true },
    senaraiKelas: { type: Array, required: true },
    kelas: { type: Object, default: null },
    lokasi: { type: Array, required: true },
    sesi: { type: Number, required: true },
    sudahLogin: { type: Boolean, default: false },
})

const akar = ref(null)
const pilih = async (nama) => {
    props.form.kelas = nama
    props.form.subjek = []
    props.form.bayaran = 'penuh'
    await nextTick()
    akar.value.querySelector(nama ? '.tajuk-kelas' : '.kad-kelas')?.focus({ preventScroll: true })
    window.scrollTo({ top: 0 })
}
</script>

<template>
    <div ref="akar">
        <p v-if="!sudahLogin" class="squircle [--jejari:18px] bg-[#FFF3C4] p-4 text-sm">
            Borang ini untuk pelajar baru. Sudah belajar di sini?
            <a href="/login" class="font-semibold underline underline-offset-4">Log masuk</a>,
            atau minta link akaun daripada admin.
        </p>

        <InfoKelas v-if="kelas" :kelas="kelas" :form="form" :ralat="ralat" :lokasi="lokasi" class="mt-6" @tukar="pilih('')" />

        <section v-else class="mt-8" aria-label="Pilih kelas">
            <p v-if="ralat.kelas" role="alert" tabindex="-1" class="mb-3 text-sm text-[#B3243F]">{{ ralat.kelas }}</p>

            <div class="grid gap-3 sm:grid-cols-2">
                <button
                    v-for="k in senaraiKelas" :key="k.nama" type="button"
                    class="kad-kelas squircle [--jejari:24px] border-2 border-transparent bg-[#F3F4FC] p-5 text-left transition-[border-color,transform] duration-150 hover:border-[#C5C9E8] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#373A96]/30 active:scale-[.98]"
                    @click="pilih(k.nama)"
                >
                    <span class="flex items-start justify-between gap-3">
                        <span>
                            <span class="block text-xl font-semibold tracking-[-.015em]">{{ k.nama }}</span>
                            <span class="block text-sm text-[#55588A]">Sesi {{ sesi }}</span>
                        </span>
                        <span class="text-right text-xl font-semibold tabular-nums">RM{{ k.yuran }}<span class="block text-xs font-normal text-[#55588A]">sebulan</span></span>
                    </span>
                    <JalurMinggu :hari="k.hari" class="mt-4" />
                    <span class="mt-2 block text-sm font-medium">{{ k.masa }}</span>
                </button>
            </div>
        </section>
    </div>
</template>
