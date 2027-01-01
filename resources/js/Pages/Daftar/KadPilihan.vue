<script setup>
import { computed } from 'vue'

// Kad pilihan kaca yang menjadi kuning apabila dipilih. Model array = boleh pilih lebih daripada satu.
const props = defineProps({
    nama: { type: String, required: true }, // nama kumpulan
    nilai: { type: String, required: true },
})
defineOptions({ inheritAttrs: false })
const dipilih = defineModel({ type: [String, Array] })

const banyak = computed(() => Array.isArray(dipilih.value))
const aktif = computed(() => banyak.value ? dipilih.value.includes(props.nilai) : dipilih.value === props.nilai)
</script>

<template>
    <label class="kad relative block h-full cursor-pointer has-[:disabled]:cursor-not-allowed has-[:disabled]:opacity-45">
        <input v-model="dipilih" :type="banyak ? 'checkbox' : 'radio'" :name="nama" :value="nilai" v-bind="$attrs" class="peer sr-only" />
        <div
            class="isi squircle [--jejari:20px] flex h-full min-h-[3.25rem] items-center gap-3 px-3.5 py-3 peer-focus-visible:ring-4 peer-focus-visible:ring-[#43209C]/35"
            :class="aktif ? 'kilat-kuning' : 'kaca'"
        >
            <slot :aktif="aktif" />
        </div>
    </label>
</template>

<style scoped>
.isi { transition: transform .12s ease-out; }
.kad:active .isi { transform: scale(.98); }
@media (prefers-reduced-motion: reduce) { .kad:active .isi { transform: none; } }
</style>
