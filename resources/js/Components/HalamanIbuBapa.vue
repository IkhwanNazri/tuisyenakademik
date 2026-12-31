<script setup>
/**
 * Rangka halaman dalam ibu bapa (Ujian, Sejarah).
 * Telefon: kepala ungu dengan butang balik. Desktop: kepala biasa AppLayout.
 * Slot kanan = kawalan di kepala (contoh butang anak), hanya pada telefon.
 */
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '../Layouts/AppLayout.vue'
import Ikon from './Ikon.vue'
import { ikonKiri } from '../ikon/biskit.js'
import { useIsMobile } from '../composables/useIsMobile.js'

defineProps({
    tajuk: { type: String, required: true },
    sub: { type: String, default: '' },
})

const telefon = useIsMobile()
</script>

<template>
    <Head :title="tajuk" />

    <AppLayout :title="tajuk" :penuh="telefon" :tanpa-alert="telefon">
        <div v-if="telefon" class="latar min-h-full px-4 pb-32 pt-[max(env(safe-area-inset-top),16px)] text-[#2A2440] dark:text-[#EEEBFA]">
            <header class="flex min-h-12 items-center gap-3 text-white">
                <Link href="/dashboard" aria-label="Balik ke Home" class="balik grid size-11 shrink-0 place-items-center rounded-full bg-white/20 text-xl"><Ikon :ikon="ikonKiri" :tebal="2" /></Link>
                <div class="min-w-0 flex-1">
                    <h1 class="text-[26px] font-bold leading-tight tracking-tight">{{ tajuk }}</h1>
                    <p v-if="sub" class="truncate text-[15px]">{{ sub }}</p>
                </div>
                <slot name="kanan" />
            </header>
            <div class="mt-5"><slot /></div>
        </div>
        <div v-else class="mx-auto max-w-4xl pb-6 text-[#2A2440] dark:text-[#EEEBFA]"><slot /></div>
    </AppLayout>
</template>

<style scoped>
.latar { background: radial-gradient(70% 180px at 80% 0, rgba(255, 255, 255, .3), transparent), linear-gradient(180deg, #5B21B6, #7C4BDB 150px, #F3EDFD 400px); }
.dark .latar { background: linear-gradient(180deg, #4C1D95, #0F0E17 380px); }
.balik { transition: transform .12s ease; }
.balik:active { transform: scale(.92); }
.balik:focus-visible { outline: 3px solid #FFD84D; }
</style>
