<script setup>
// Api berkilat dengan bilangan kelas berturut-turut di tengah. Sifar = api padam.
defineProps({ bilangan: { type: Number, required: true } })

const API = 'M60 4C66 30 100 46 105 84C109 116 87 136 60 136C33 136 11 116 15 84C17 66 27 58 28 38C40 45 45 54 46 64C56 50 61 28 60 4Z'
</script>

<template>
    <div class="relative mx-auto h-[150px] w-[132px]" :class="!bilangan && 'padam'">
        <svg viewBox="0 0 120 140" class="api size-full" aria-hidden="true">
            <defs>
                <linearGradient id="api-luar" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#FF9DB4" /><stop offset="1" stop-color="#E8335F" /></linearGradient>
                <linearGradient id="api-tengah" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#FFC46B" /><stop offset="1" stop-color="#FF7A2F" /></linearGradient>
                <linearGradient id="api-dalam" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#FFF6C9" /><stop offset="1" stop-color="#FFD84D" /></linearGradient>
            </defs>
            <path :d="API" fill="url(#api-luar)" />
            <path :d="API" fill="url(#api-tengah)" transform="translate(12 28) scale(.8)" />
            <path :d="API" fill="url(#api-dalam)" transform="translate(23 53) scale(.61)" />
            <!-- Kilauan -->
            <path d="M23 86C22 74 29 66 32 56" fill="none" stroke="#fff" stroke-opacity=".75" stroke-width="5" stroke-linecap="round" />
        </svg>
        <span class="absolute inset-x-0 bottom-[15px] text-center text-[34px] font-extrabold leading-none tabular-nums text-[#5A1A00]">{{ bilangan }}</span>
    </div>
</template>

<style scoped>
.api { filter: drop-shadow(0 14px 16px rgba(232, 51, 95, .35)); transform-origin: 50% 100%; animation: nyala .7s cubic-bezier(.2, .9, .3, 1.3) backwards; }
.padam { filter: grayscale(1); opacity: .55; }
@keyframes nyala { from { transform: scale(.7, .3); } }
@media (prefers-reduced-motion: reduce) { .api { animation: none; } }
</style>
