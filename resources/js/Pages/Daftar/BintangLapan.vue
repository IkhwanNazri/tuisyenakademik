<script setup>
// Bintang 8 bucu daripada logo Akademik Terbilang.
// `putaran` (darjah): bintang berpusing, kandungan di tengah kekal tegak.
defineProps({ putaran: { type: Number, default: 0 } })

const JEJARI_LUAR = 48
const JEJARI_DALAM = JEJARI_LUAR * Math.cos(Math.PI / 4) / Math.cos(Math.PI / 8)

const titik = Array.from({ length: 16 }, (_, i) => {
    const jejari = i % 2 === 0 ? JEJARI_LUAR : JEJARI_DALAM
    const sudut = (i * Math.PI) / 8
    return `${50 + jejari * Math.sin(sudut)},${50 - jejari * Math.cos(sudut)}`
}).join(' ')
</script>

<template>
    <div class="relative grid place-items-center">
        <svg viewBox="0 0 100 100" class="bintang absolute inset-0 size-full" :style="{ transform: `rotate(${putaran}deg)` }" aria-hidden="true">
            <polygon :points="titik" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="miter" vector-effect="non-scaling-stroke" />
        </svg>
        <div class="relative text-center"><slot /></div>
    </div>
</template>

<style scoped>
.bintang { transition: transform .7s cubic-bezier(.22, 1, .36, 1); }
@media (prefers-reduced-motion: reduce) {
    .bintang { transition: none; }
}
</style>
