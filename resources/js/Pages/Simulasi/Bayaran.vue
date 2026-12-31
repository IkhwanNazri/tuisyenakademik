<script setup>
import { ref } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import { rm } from '../../composables/format.js'

// Page bayaran palsu (laptop sahaja). Data datang dari SimulasiBayaranController@papar
const props = defineProps({
    kodBil: { type: String, required: true },
    jumlah: { type: Number, required: true },
    keterangan: { type: String, required: true },
    pelajar: { type: String, default: '' },
})

const menghantar = ref(false)

const selesai = (berjaya) => {
    router.post(`/simulasi-bayaran/${props.kodBil}`, { berjaya }, {
        onStart: () => { menghantar.value = true },
        onFinish: () => { menghantar.value = false },
    })
}
</script>

<template>
    <Head title="Simulasi bayaran" />

    <main class="grid min-h-[100dvh] place-items-center bg-[#E6E9F8] p-4 text-[#23256B]">
        <section class="kad-kaca w-full max-w-md !bg-white p-6 sm:p-8">
            <p class="rounded-2xl bg-[#FFD84D] px-4 py-3 text-sm font-semibold">Mode simulasi. Tiada duit sebenar.</p>

            <p class="mt-6 text-5xl font-semibold tracking-tight">{{ rm(jumlah) }}</p>
            <p class="mt-2 text-[#55588A]">{{ keterangan }}</p>
            <p class="break-words text-[#55588A]">{{ pelajar }}</p>
            <p class="mt-1 text-sm text-[#55588A]">Bil {{ kodBil }}</p>

            <div class="mt-8 grid gap-3">
                <button type="button" :disabled="menghantar" class="h-12 rounded-full bg-green-700 font-semibold text-white active:scale-[.98] disabled:opacity-50" @click="selesai(true)">
                    Bayaran berjaya
                </button>
                <button type="button" :disabled="menghantar" class="h-12 rounded-full bg-[#FBE3E8] font-semibold text-[#8E1B32] active:scale-[.98] disabled:opacity-50" @click="selesai(false)">
                    Bayaran gagal
                </button>
            </div>
        </section>
    </main>
</template>
