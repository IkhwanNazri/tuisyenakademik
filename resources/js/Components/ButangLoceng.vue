<script setup>
// Loceng notis kelas. Titik kuning = ada notis belum dibaca.
import { faBell } from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { useAlertKelas } from '../composables/useAlertKelas.js'

const { belumBaca } = useAlertKelas()
const buka = () => window.dispatchEvent(new Event('buka-alert'))
</script>

<template>
    <button type="button" class="relative grid size-11 place-items-center rounded-2xl transition-transform active:scale-[.94]" :aria-label="belumBaca.length ? `Notis kelas, ${belumBaca.length} belum dibaca` : 'Notis kelas'" @click="buka">
        <FontAwesomeIcon :icon="faBell" class="text-[19px]" aria-hidden="true" />
        <span v-if="belumBaca.length" class="absolute -right-0.5 -top-0.5 size-3 rounded-full bg-[#FFC83D] ring-2 ring-white/70"></span>
    </button>
</template>
