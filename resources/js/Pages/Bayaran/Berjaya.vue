<script setup>
import { computed } from 'vue'
import { Head, usePage } from '@inertiajs/vue3'
import { rm } from '../../composables/format.js'

// Selepas bayaran disahkan. Data datang dari TransactionController@berjaya
defineProps({
    jumlah: { type: Number, required: true },
    keterangan: { type: String, required: true },
    pelajar: { type: String, default: '' },
    pautanResit: { type: String, required: true },
    pautanWasap: { type: String, required: true },
})

const sudahLogin = computed(() => Boolean(usePage().props.auth.user))
</script>

<template>
    <Head title="Bayaran berjaya" />

    <!-- Telefon: maklumat di tengah, butang di bawah (zon ibu jari) -->
    <main class="flex min-h-[100dvh] flex-col bg-[#F3EFFA] px-4 text-[#2A2440] dark:bg-[#0F0E17] dark:text-[#EEEBFA] sm:items-center sm:justify-center">
        <section class="flex flex-1 flex-col items-center justify-center py-8 text-center sm:flex-none">
            <span class="tanda grid size-20 place-items-center bg-emerald-600 text-white" aria-hidden="true">
                <svg viewBox="0 0 24 24" class="size-10" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path class="garis" pathLength="1" d="M5 12.5l4.5 4.5L19 7.5" /></svg>
            </span>
            <h1 class="mt-6 text-xl font-semibold">Bayaran berjaya</h1>
            <p class="mt-2 text-5xl font-bold tracking-tight tabular-nums">{{ rm(jumlah) }}</p>
            <p class="mt-4 text-[#6B6680] dark:text-[#A9A4C0]">{{ keterangan }}</p>
            <p class="break-words font-medium">{{ pelajar }}</p>
        </section>

        <div class="w-full max-w-md space-y-3 pb-[max(env(safe-area-inset-bottom),24px)] text-base font-semibold">
            <a :href="pautanWasap" target="_blank" rel="noopener" class="butang bg-purple-900 text-white dark:bg-violet-600">Hantar resit ke WhatsApp</a>
            <a :href="pautanResit" target="_blank" rel="noopener" class="butang bg-white dark:bg-[#1A1826]">Buka resit PDF</a>
            <a :href="sudahLogin ? '/dashboard' : '/login'" class="butang text-purple-900 dark:text-violet-300">{{ sudahLogin ? 'Kembali ke Home' : 'Log masuk' }}</a>
        </div>
    </main>
</template>

<style scoped>
.butang { display: grid; place-items: center; min-height: 56px; border-radius: 16px; transition: transform .15s ease; }
.butang:active { transform: scale(.97); }
.butang:focus-visible { outline: 3px solid #A78BFA; outline-offset: 2px; }
.tanda { border-radius: 26px; animation: timbul .5s cubic-bezier(.2, .9, .3, 1.2) both; }
@supports (corner-shape: squircle) {
    .butang { border-radius: 28px; corner-shape: squircle; }
    .tanda { border-radius: 44px; corner-shape: squircle; }
}
.garis { stroke-dasharray: 1; animation: lukis .35s ease-out .3s both; }
@keyframes timbul { from { opacity: 0; transform: scale(.6); } }
@keyframes lukis { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }
@media (prefers-reduced-motion: reduce) {
    .tanda, .garis { animation: none; }
    .butang { transition: none; }
}
</style>
