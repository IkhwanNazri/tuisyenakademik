<script setup>
import { ref } from 'vue'

// Salin info satu kelas untuk ditampal di WhatsApp. Teks dari MesejWasap::infoKelas
defineProps({ senarai: { type: Array, required: true } }) // [{ nama, teks }]

const disalin = ref('')
const gagal = ref(null) // browser tidak benarkan salin: tunjuk teks untuk disalin sendiri

const salin = async ({ nama, teks }) => {
    gagal.value = null
    try {
        await navigator.clipboard.writeText(teks)
        disalin.value = nama
        setTimeout(() => { if (disalin.value === nama) disalin.value = '' }, 2000)
    } catch {
        gagal.value = teks
    }
}
</script>

<template>
    <div class="rounded-2xl bg-white p-4 dark:bg-[#1A1826]">
        <p class="text-sm font-semibold">Salin info kelas</p>
        <p class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">Tampal di WhatsApp. Link di dalamnya tunjuk kelas itu sahaja.</p>
        <div class="tanpa-skrol -mx-4 mt-3 flex gap-2 overflow-x-auto px-4 md:mx-0 md:flex-wrap md:px-0" aria-live="polite">
            <button
                v-for="k in senarai" :key="k.nama" type="button"
                class="min-h-11 shrink-0 rounded-full px-4 text-sm font-semibold"
                :class="disalin === k.nama ? 'bg-green-700 text-white' : 'bg-[#F0EAFB] text-purple-900 hover:bg-[#E4D9F8] dark:bg-white/10 dark:text-white'"
                @click="salin(k)"
            >{{ disalin === k.nama ? 'Sudah disalin' : k.nama }}</button>
        </div>
        <textarea v-if="gagal" readonly rows="8" :value="gagal" aria-label="Info kelas untuk disalin" class="mt-3 w-full rounded-xl text-sm dark:bg-white/5" @focus="$event.target.select()" />
    </div>
</template>
