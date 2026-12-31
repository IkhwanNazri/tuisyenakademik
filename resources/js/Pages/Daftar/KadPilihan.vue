<script setup>
// Kad radio squircle. Dipakai untuk status pelajar dan kelas.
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
            class="squircle [--jejari:24px] flex h-full flex-col border-2 bg-white p-5 transition-[border-color,transform] duration-150 group-active:scale-[.98]
                peer-focus-visible:ring-4 peer-focus-visible:ring-[#373A96]/30"
            :class="dipilih === nilai ? 'border-[#373A96]' : 'border-transparent hover:border-[#C5C9E8]'"
        >
            <slot :aktif="dipilih === nilai" />
        </div>
    </label>
</template>
