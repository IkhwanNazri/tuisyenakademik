<script setup>
// Lencana heksagon. Belum dapat = pudar, dengan syarat untuk mendapatkannya.
import { faBookOpen, faBullseye, faCrown, faStar } from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

defineProps({ lencana: { type: Object, required: true } }) // { kunci, nama, syarat, dapat }
const IKON = { cemerlang: faCrown, konsisten: faBookOpen, skor: faStar, disiplin: faBullseye }
</script>

<template>
    <div class="flex flex-col items-center text-center">
        <span class="relative grid size-[76px] place-items-center" :class="!lencana.dapat && 'opacity-35 grayscale'">
            <svg viewBox="0 0 80 88" class="absolute inset-0 size-full" aria-hidden="true">
                <defs><linearGradient :id="`hex-${lencana.kunci}`" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#8B4FE0" /><stop offset="1" stop-color="#3B0F80" /></linearGradient></defs>
                <path d="M40 4l33 19v42L40 84 7 65V23z" :fill="`url(#hex-${lencana.kunci})`" stroke="#E9A93A" stroke-width="4" stroke-linejoin="round" />
            </svg>
            <FontAwesomeIcon :icon="IKON[lencana.kunci]" class="relative text-[28px] text-[#FFC83D] drop-shadow-[0_2px_2px_rgba(0,0,0,.35)]" />
        </span>
        <p class="mt-2 text-sm font-semibold leading-tight">{{ lencana.nama }}</p>
        <p class="mt-0.5 text-xs leading-tight text-[#6B6680] dark:text-[#A9A4C0]">{{ lencana.dapat ? 'Sudah dapat' : lencana.syarat }}</p>
    </div>
</template>
