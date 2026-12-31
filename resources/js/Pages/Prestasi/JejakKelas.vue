<script setup>
// Tujuh kelas berturut: hadir (tanda), tidak hadir (kosong bergaris), akan datang (pudar).
import Ikon from '../../Components/Ikon.vue'
import { ikonTanda } from '../../ikon/biskit.js'
import { dariKunci } from '../../composables/kelas.js'

defineProps({ kelas: { type: Array, required: true } }) // [{ tarikh, status: hadir|tidak|akan }]

const HARI = ['Ahd', 'Isn', 'Sel', 'Rab', 'Kha', 'Jum', 'Sab']
const SEBUTAN = { hadir: 'hadir', tidak: 'tidak hadir', akan: 'akan datang' }
</script>

<template>
    <ol class="jejak flex">
        <li v-for="k in kelas" :key="k.tarikh" class="flex min-w-0 flex-1 flex-col items-center text-xs" :class="`k-${k.status}`">
            <span class="font-medium">{{ HARI[dariKunci(k.tarikh).getDay()] }}</span>
            <span class="tali relative my-1.5 grid h-7 w-full place-items-center"><span class="bulat grid size-7 place-items-center rounded-full"><Ikon v-if="k.status === 'hadir'" :ikon="ikonTanda" :tebal="3" class="text-base" /></span></span>
            <span class="font-semibold tabular-nums">{{ dariKunci(k.tarikh).getDate() }}</span>
            <span class="sr-only">{{ SEBUTAN[k.status] }}</span>
        </li>
    </ol>
</template>

<style scoped>
.tali::before { content: ''; position: absolute; left: 0; right: 0; height: 8px; background: #F3EDF7; }
li:first-child .tali::before { left: 50%; }
li:last-child .tali::before { right: 50%; }
.k-hadir .tali::before { background: #FFD3DD; }
.bulat { position: relative; background: #EDE6F3; }
.k-hadir .bulat { background: linear-gradient(180deg, #FF8FA9, #DD2F5B); color: #fff; box-shadow: inset 0 2px 1px rgba(255, 255, 255, .6), 0 5px 8px -4px rgba(221, 47, 91, .8); }
.k-tidak .bulat { background: #fff; box-shadow: inset 0 0 0 2.5px #B9B2C8; }
.k-akan { color: #6B6680; }
.dark .tali::before { background: #2F2A44; }
.dark .k-hadir .tali::before { background: #6B2440; }
.dark .bulat { background: #3A3452; }
.dark .k-hadir .bulat { background: linear-gradient(180deg, #FF8FA9, #DD2F5B); }
.dark .k-tidak .bulat { background: #1D1A2C; }
.dark .k-akan { color: #B4AFCA; }
</style>
