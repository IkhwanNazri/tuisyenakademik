<script setup>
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
            v-model="form.mykid" label="No. MyKid / IC anak (jika ada)" inputmode="numeric" maxlength="14" class="disabled:text-[#55588A]"
            :disabled="form.tiada_mykid" :placeholder="form.tiada_mykid ? 'Belum ada IC' : '150102101234'" :ralat="form.tiada_mykid ? '' : ralat.mykid"
        >
            <template #butang>
                <button type="button" class="tiada squircle [--jejari:12px] px-3.5 text-sm font-semibold" :class="form.tiada_mykid ? 'bg-[#373A96] text-white' : 'bg-[#DDE0F4] text-[#23256B]'" :aria-pressed="form.tiada_mykid" aria-label="Anak belum ada MyKid atau IC" @click="tukarTiadaIc">Tiada</button>
            </template>
        </MedanInput>
        <MedanInput v-model="form.umur" label="Umur (2027)" :pilihan="UMUR" :ralat="ralat.umur" />
        <MedanInput v-model="form.gender" label="Jantina" :pilihan="JANTINA" :ralat="ralat.gender" />
    </div>
</template>

<style scoped>
.tiada { transition: transform .12s ease-out, background-color .15s ease; }
.tiada:active { transform: scale(.96); }
.tiada:focus-visible { outline: 3px solid #FFD84D; outline-offset: 1px; }
</style>
