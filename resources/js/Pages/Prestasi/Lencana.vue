<script setup>
// Lencana heksagon. Belum dapat = pudar, dengan syarat untuk mendapatkannya.
import { ikonBukuBuka, ikonSasaran, ikonMahkota, ikonBintang } from '../../ikon/biskit.js'
import Ikon from '../../Components/Ikon.vue'

defineProps({ lencana: { type: Object, required: true } }) // { kunci, nama, syarat, dapat }
const IKON = { cemerlang: ikonMahkota, konsisten: ikonBukuBuka, skor: ikonBintang, disiplin: ikonSasaran }
</script>

<template>
    <div class="flex flex-col items-center text-center">
        <span class="relative grid size-[76px] place-items-center" :class="!lencana.dapat && 'opacity-35 grayscale'">
            <svg viewBox="0 0 80 88" class="absolute inset-0 size-full" aria-hidden="true">
                <defs><linearGradient :id="`hex-${lencana.kunci}`" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#8B4FE0" /><stop offset="1" stop-color="#3B0F80" /></linearGradient></defs>
                <path d="M40 4l33 19v42L40 84 7 65V23z" :fill="`url(#hex-${lencana.kunci})`" stroke="#E9A93A" stroke-width="4" stroke-linejoin="round" />
            </svg>
            <Ikon :ikon="IKON[lencana.kunci]" class="relative text-[28px] text-[#FFC83D] drop-shadow-[0_2px_2px_rgba(0,0,0,.35)]" />
        </span>
        <p class="mt-2 text-sm font-semibold leading-tight">{{ lencana.nama }}</p>
        <p class="mt-0.5 text-xs leading-tight text-[#6B6680] dark:text-[#A9A4C0]">{{ lencana.dapat ? 'Sudah dapat' : lencana.syarat }}</p>
    </div>
</template>
