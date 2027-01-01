<script setup>
import KadPilihan from './KadPilihan.vue'
import MedanInput from './MedanInput.vue'

// Langkah 2: maklumat pelajar
const props = defineProps({
    form: { type: Object, required: true },
    ralat: { type: Object, required: true },
})

// Anak bawah 12 tahun mungkin belum ada IC
const tukarTiadaIc = () => {
    props.form.tiada_mykid = !props.form.tiada_mykid
    props.form.mykid = ''
}

// 5 hingga 17 tahun, kemudian "Lain-lain"
const UMUR = [
    ...Array.from({ length: 13 }, (_, i) => ({ nilai: `${i + 5} Tahun`, label: `${i + 5} tahun` })),
    { nilai: 'Lain', label: 'Lain-lain' },
]
const JANTINA = [
    { nilai: 'Male', label: 'Lelaki' },
    { nilai: 'Female', label: 'Perempuan' },
]
</script>

<template>
    <div class="grid gap-5 sm:grid-cols-2">
        <MedanInput v-model="form.student_name" class="sm:col-span-2" label="Nama Penuh Pelajar" placeholder="Contoh: Muhammad Ali bin Ahmad" :ralat="ralat.student_name" />
        <MedanInput
            v-model="form.mykid" label="No. MyKid / IC anak (jika ada)" inputmode="numeric" maxlength="14" class="disabled:text-[#5C5280]"
            :disabled="form.tiada_mykid" :placeholder="form.tiada_mykid ? 'Belum ada IC' : '150102101234'" :ralat="form.tiada_mykid ? '' : ralat.mykid"
        >
            <template #butang>
                <button type="button" class="tiada squircle [--jejari:13px] px-3.5 text-sm font-semibold" :class="form.tiada_mykid ? 'kilat-kuning text-[#24124F]' : 'bg-[#43209C]/10 text-[#43209C]'" :aria-pressed="form.tiada_mykid" aria-label="Anak belum ada MyKid atau IC" @click="tukarTiadaIc">Tiada</button>
            </template>
        </MedanInput>
        <MedanInput v-model="form.umur" label="Umur (2027)" :pilihan="UMUR" :ralat="ralat.umur" />
        <fieldset>
            <legend class="mb-1.5 text-[.9375rem] font-semibold">Jantina</legend>
            <div class="grid grid-cols-2 gap-2.5">
                <KadPilihan v-for="(j, i) in JANTINA" :key="j.nilai" v-model="form.gender" nama="gender" :nilai="j.nilai" :aria-invalid="ralat.gender && i === 0 ? 'true' : undefined" :aria-describedby="ralat.gender ? 'ralat-jantina' : undefined">
                    <span class="flex-1 text-center font-semibold">{{ j.label }}</span>
                </KadPilihan>
            </div>
            <p v-if="ralat.gender" id="ralat-jantina" class="mt-1.5 text-sm text-[#B3243F]">{{ ralat.gender }}</p>
        </fieldset>
    </div>
</template>

<style scoped>
.tiada { transition: transform .12s ease-out, background-color .15s ease; }
.tiada:active { transform: scale(.96); }
.tiada:focus-visible { outline: 3px solid #FFD328; outline-offset: 1px; }
</style>
