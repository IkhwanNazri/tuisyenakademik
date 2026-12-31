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
    'squircle [--jejari:16px] w-full border-2 bg-[#F3F4FC] px-4 py-3 text-base text-[#23256B] outline-none transition-colors',
    'placeholder:text-[#74779C] focus:border-[#373A96] focus:bg-white focus:ring-4 focus:ring-[#373A96]/15',
    props.ralat ? 'border-[#C62F4B]' : 'border-transparent hover:border-[#C5C9E8]',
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
        <label :for="id" class="mb-2 block text-sm font-medium text-[#23256B]">{{ label }}</label>

        <select v-if="komponen === 'select'" v-model="nilai" v-bind="{ ...$attrs, ...atribut }">
            <option value="">Pilih</option>
            <option v-for="p in pilihan" :key="p.nilai" :value="p.nilai">{{ p.label }}</option>
        </select>
        <textarea v-else-if="komponen === 'textarea'" v-model="nilai" rows="3" v-bind="{ ...$attrs, ...atribut }"></textarea>
        <div v-else class="relative">
            <input v-model="nilai" :type="jenis" v-bind="{ ...$attrs, ...atribut }" :class="$slots.butang && 'pr-28'" />
            <!-- Butang kecil dalam medan, contoh: "Tiada" -->
            <div v-if="$slots.butang" class="absolute inset-y-1.5 right-1.5 flex"><slot name="butang" /></div>
        </div>

        <p v-if="ralat" :id="`${id}-ralat`" class="mt-1.5 text-sm text-[#B3243F]">{{ ralat }}</p>
    </div>
</template>
