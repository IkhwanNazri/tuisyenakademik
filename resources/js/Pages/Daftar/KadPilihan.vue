<script setup>
// Kad radio squircle. Dipakai untuk pilihan kelas.
defineProps({
    nama: { type: String, required: true },  // nama kumpulan radio
    nilai: { type: String, required: true },
})
const dipilih = defineModel({ type: String })
</script>

<template>
    <label class="group relative block h-full cursor-pointer">
        <input v-model="dipilih" type="radio" :name="nama" :value="nilai" class="peer sr-only" />
        <div
            class="squircle [--jejari:24px] flex h-full flex-col border-2 p-5 transition-[border-color,background-color,transform] duration-150 group-active:scale-[.98]
                peer-focus-visible:ring-4 peer-focus-visible:ring-[#373A96]/30"
            :class="dipilih === nilai ? 'border-[#373A96] bg-[#E6E9F8]' : 'border-transparent bg-[#F3F4FC] hover:border-[#C5C9E8]'"
        >
            <slot :aktif="dipilih === nilai" />
        </div>
    </label>
</template>
