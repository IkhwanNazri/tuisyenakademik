<script setup>
// Jalur Isnin-Sabtu: hari kelas dicat macam pen highlighter.
defineProps({
    hari: { type: Array, required: true }, // contoh: ['Isnin', 'Selasa']
    gelap: { type: Boolean, default: false }, // true = atas latar indigo
})

const MINGGU = [
    { nama: 'Isnin', ringkas: 'Isn' },
    { nama: 'Selasa', ringkas: 'Sel' },
    { nama: 'Rabu', ringkas: 'Rab' },
    { nama: 'Khamis', ringkas: 'Kha' },
    { nama: 'Jumaat', ringkas: 'Jum' },
    { nama: 'Sabtu', ringkas: 'Sab' },
]
</script>

<template>
    <div>
        <span class="sr-only">{{ hari.join(' & ') }}</span>
        <div class="grid grid-cols-6 gap-1" aria-hidden="true">
            <span
                v-for="h in MINGGU" :key="h.nama"
                class="rounded-lg py-1.5 text-center text-xs transition-colors duration-300"
                :class="hari.includes(h.nama)
                    ? 'bg-[#FFD84D] font-semibold text-[#23256B]'
                    : gelap ? 'bg-white/10 text-white/70' : 'bg-[#EEF0FA] text-[#62658F]'"
            >
                {{ h.ringkas }}
            </span>
        </div>
    </div>
</template>
