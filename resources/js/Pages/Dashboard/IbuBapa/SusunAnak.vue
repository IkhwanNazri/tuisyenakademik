<script setup>
// Tukar kedudukan anak. Nombor di sini = butang 1, 2 di hero. Disimpan terus bila anak panah ditekan.
import { router } from '@inertiajs/vue3'
import { ikonBawah, ikonAtas } from '../../../ikon/biskit.js'
import Ikon from '../../../Components/Ikon.vue'

const props = defineProps({ anak: { type: Array, required: true } })

const alih = (dari, ke) => {
    const susunan = props.anak.map((a) => a.daftar_id)
    susunan.splice(ke, 0, susunan.splice(dari, 1)[0])
    router.put('/user/anak/susunan', { susunan }, { preserveScroll: true, preserveState: true })
}
</script>

<template>
    <TransitionGroup tag="ol" name="susun" class="space-y-2">
        <li v-for="(a, i) in anak" :key="a.daftar_id" class="flex items-center gap-3 rounded-2xl bg-[#F3EFFA] p-2.5 dark:bg-white/10">
            <span class="grid size-10 shrink-0 place-items-center rounded-full bg-[#FFD84D] text-lg font-bold text-[#241A3D]">{{ i + 1 }}</span>
            <span class="min-w-0 flex-1 leading-tight"><span class="block break-words font-semibold">{{ a.nama }}</span><span class="text-sm">{{ a.kelas }}</span></span>
            <button type="button" class="panah" :disabled="i === 0" :aria-label="`Naikkan ${a.nama}`" @click="alih(i, i - 1)"><Ikon :ikon="ikonAtas" /></button>
            <button type="button" class="panah" :disabled="i === anak.length - 1" :aria-label="`Turunkan ${a.nama}`" @click="alih(i, i + 1)"><Ikon :ikon="ikonBawah" /></button>
        </li>
    </TransitionGroup>
</template>

<style scoped>
.panah { display: grid; place-items: center; width: 44px; height: 44px; flex: none; border-radius: 14px; background: #fff; color: #5B21B6; transition: transform .12s ease-out; }
.dark .panah { background: rgba(255, 255, 255, .12); color: #DDD6FE; }
.panah:active { transform: scale(.92); }
.panah:disabled { opacity: .35; }
.susun-move { transition: transform .35s cubic-bezier(.2, .9, .3, 1); }
@media (prefers-reduced-motion: reduce) { .susun-move { transition: none; } }
</style>
