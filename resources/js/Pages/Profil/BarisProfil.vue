<script setup>
// Satu baris tekan dalam Profil. suis: true/false = papar suis, null = anak panah
import Ikon from '../../Components/Ikon.vue'
import { ikonKanan, ikonKunci } from '../../ikon/biskit.js'

defineProps({
    label: { type: String, required: true },
    ikon: { type: Object, default: () => ikonKunci },
    suis: { type: Boolean, default: null },
})
defineEmits(['tekan'])
</script>

<template>
    <button
        type="button" :role="suis === null ? undefined : 'switch'" :aria-checked="suis === null ? undefined : suis"
        class="flex min-h-14 w-full items-center gap-4 px-5 text-left font-medium active:bg-[#F1EAFD] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-violet-500 dark:active:bg-white/5"
        @click="$emit('tekan', $event)"
    >
        <Ikon :ikon="ikon" class="text-2xl text-purple-800 dark:text-purple-300" />
        <span class="flex-1">{{ label }}</span>
        <span v-if="suis !== null" class="suis" :class="suis && 'suis-hidup'"></span>
        <Ikon v-else :ikon="ikonKanan" :tebal="2" class="text-xl text-[#77718F] dark:text-[#A9A4C0]" />
    </button>
</template>

<style scoped>
.suis { position: relative; width: 50px; height: 30px; border-radius: 99px; background: #CFC8E0; transition: background-color .2s; }
.suis::after { content: ''; position: absolute; left: 3px; top: 3px; width: 24px; height: 24px; border-radius: 50%; background: #fff; box-shadow: 0 2px 4px rgba(0, 0, 0, .25); transition: transform .2s cubic-bezier(.2, .9, .3, 1); }
.suis-hidup { background: #7C3AED; }
.suis-hidup::after { transform: translateX(20px); }
@media (prefers-reduced-motion: reduce) { .suis, .suis::after { transition: none; } }
</style>
