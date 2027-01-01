<script setup>
import { computed, useId } from 'vue'

// Satu medan borang: label, input / pilihan / teks panjang, dan mesej ralat.
const props = defineProps({
    label: { type: String, required: true },
    jenis: { type: String, default: 'text' }, // text | email | tel | password | teks-panjang
    pilihan: { type: Array, default: null },  // [{ nilai, label }] -> jadi dropdown
    ralat: { type: String, default: '' },
})
defineOptions({ inheritAttrs: false })

const nilai = defineModel({ type: String })
const id = useId()

const komponen = computed(() => {
    if (props.pilihan) return 'select'
    return props.jenis === 'teks-panjang' ? 'textarea' : 'input'
})

const gaya = computed(() => [
    'kaca squircle [--jejari:18px] w-full min-h-[3.25rem] appearance-none border-0 px-4 py-3 text-base text-[#24124F] outline-none transition-shadow disabled:opacity-70',
    'placeholder:text-[#655B87]',
    props.ralat && 'kaca--ralat',
])

const atribut = computed(() => ({
    id,
    class: gaya.value,
    'aria-invalid': props.ralat ? 'true' : undefined,
    'aria-describedby': props.ralat ? `${id}-ralat` : undefined,
}))
</script>

<template>
    <div>
        <label :for="id" class="mb-1.5 block text-[.9375rem] font-semibold text-[#24124F]">{{ label }}</label>

        <div v-if="komponen === 'select'" class="relative">
            <select v-model="nilai" v-bind="{ ...$attrs, ...atribut }">
                <option value="">Pilih</option>
                <option v-for="p in pilihan" :key="p.nilai" :value="p.nilai">{{ p.label }}</option>
            </select>
            <svg viewBox="0 0 24 24" fill="none" stroke="#43209C" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="pointer-events-none absolute right-4 top-1/2 size-5 -translate-y-1/2" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
        </div>
        <textarea v-else-if="komponen === 'textarea'" v-model="nilai" rows="3" v-bind="{ ...$attrs, ...atribut }"></textarea>
        <div v-else class="relative">
            <input v-model="nilai" :type="jenis" v-bind="{ ...$attrs, ...atribut }" :class="$slots.butang && 'pr-28'" />
            <!-- Butang kecil dalam medan, contoh: "Tiada" -->
            <div v-if="$slots.butang" class="absolute inset-y-1.5 right-1.5 flex"><slot name="butang" /></div>
        </div>

        <p v-if="ralat" :id="`${id}-ralat`" class="mt-1.5 text-sm text-[#B3243F]">{{ ralat }}</p>
    </div>
</template>
