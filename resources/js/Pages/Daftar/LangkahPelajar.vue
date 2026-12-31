<script setup>
import MedanInput from './MedanInput.vue'

// Langkah 2: maklumat pelajar
defineProps({
    form: { type: Object, required: true },
    ralat: { type: Object, required: true },
})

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
        <MedanInput v-model="form.mykid" label="No. MyKid / IC" inputmode="numeric" maxlength="14" placeholder="Contoh: 150102101234" :ralat="ralat.mykid" />
        <MedanInput v-model="form.umur" label="Umur (2026)" :pilihan="UMUR" :ralat="ralat.umur" />
        <MedanInput v-model="form.gender" label="Jantina" :pilihan="JANTINA" :ralat="ralat.gender" />
    </div>
</template>
