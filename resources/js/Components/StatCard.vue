<script setup>
// Kad statistik kecil: tajuk, nombor besar, nota kecil (pilihan)
defineProps({
    label: { type: String, required: true },
    value: { type: [String, Number], required: true },
    note: { type: String, default: '' },
})
</script>

<template>
    <div class="kad-kaca p-5">
        <p class="text-sm text-[#6B6485] dark:text-[#A9A3C2]">{{ label }}</p>
        <p class="mt-1 text-3xl font-bold text-[#2A2440] dark:text-[#EEEBFA]">{{ value }}</p>
        <p v-if="note" class="mt-1 text-xs text-[#8C86A3] dark:text-[#8F8AA8]">{{ note }}</p>
    </div>
</template>
