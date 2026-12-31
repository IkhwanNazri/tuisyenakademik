<script setup>
// Loceng notis. Titik kuning = ada notis belum dibaca. Padam sebaik loceng ditekan.
import { ikonLoceng } from '../ikon/biskit.js'
import Ikon from './Ikon.vue'
import { useAlertKelas } from '../composables/useAlertKelas.js'

const { bilNotis } = useAlertKelas()
const buka = () => window.dispatchEvent(new Event('buka-alert'))
</script>

<template>
    <button type="button" class="relative grid size-11 place-items-center rounded-2xl transition-transform active:scale-[.94]" :aria-label="bilNotis ? `Notis, ${bilNotis} baru` : 'Notis'" @click="buka">
        <Ikon :ikon="ikonLoceng" class="text-[23px]" aria-hidden="true" />
        <span v-if="bilNotis" class="absolute -right-0.5 -top-0.5 size-3 rounded-full bg-[#FFC83D] ring-2 ring-white/70"></span>
    </button>
</template>
