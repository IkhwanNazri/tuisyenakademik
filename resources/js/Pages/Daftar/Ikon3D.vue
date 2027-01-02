<script setup>
// Ikon 3D isometrik untuk kad pelajar lama (piala) dan pelajar baru (buku). Cahaya dari kiri atas.
defineProps({ nama: { type: String, required: true } }) // piala | buku
</script>

<template>
    <svg v-if="nama === 'piala'" viewBox="0 0 100 100" aria-hidden="true">
        <defs>
            <linearGradient id="emas" x1="0" y1="0" x2="1" y2="0"><stop stop-color="#FFE680" /><stop offset=".45" stop-color="#FFC61A" /><stop offset="1" stop-color="#D98E00" /></linearGradient>
            <linearGradient id="emas-dalam" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#B87400" /><stop offset="1" stop-color="#F2B100" /></linearGradient>
        </defs>
        <!-- Tapak isometrik: muka atas, kiri, kanan -->
        <path d="M50 70 74 82 50 94 26 82Z" fill="#8B64E8" />
        <path d="M26 82 50 94v6L26 88Z" fill="#5A31C4" />
        <path d="M74 82 50 94v6l24-12Z" fill="#3B1A93" />
        <path d="M43 62h14l3 20c-5 4-15 4-20 0Z" fill="url(#emas)" />
        <g fill="none" stroke="url(#emas)" stroke-width="6" stroke-linecap="round">
            <path d="M26 24C8 20 8 48 34 50" />
            <path d="M74 24c18-4 18 24-8 26" />
        </g>
        <path d="M23 18c0 30 10 48 27 48s27-18 27-48Z" fill="url(#emas)" />
        <ellipse cx="50" cy="18" rx="27" ry="10" fill="#FFE27A" />
        <ellipse cx="50" cy="19" rx="21" ry="6.500" fill="url(#emas-dalam)" />
        <path d="M31 28c1 13 5 23 11 28" fill="none" stroke="#fff" stroke-opacity=".75" stroke-width="4" stroke-linecap="round" />
    </svg>

    <svg v-else viewBox="0 0 100 100" aria-hidden="true">
        <!-- Buku bawah, ungu -->
        <path d="M8 58 40 42l52 24-32 16Z" fill="#7C52DE" />
        <path d="M8 58 60 82v14L8 72Z" fill="#43209C" />
        <path d="M60 82 92 66v14L60 96Z" fill="#fff" />
        <path d="m60 86 32-16M60 91l32-16" stroke="#C9B8F0" stroke-width="1.500" />
        <path d="M60 82 92 66v3L60 85Zm0 11 32-16v3L60 96Z" fill="#5A31C4" />
        <!-- Buku atas, kuning -->
        <path d="M14 36 48 19l44 22-34 17Z" fill="#FFDB45" />
        <path d="M14 36 58 58v14L14 50Z" fill="#E59E00" />
        <path d="M58 58 92 41v14L58 72Z" fill="#fff" />
        <path d="m58 62 34-17M58 67l34-17" stroke="#C9B8F0" stroke-width="1.500" />
        <path d="M58 58 92 41v3L58 61Zm0 11 34-17v3L58 72Z" fill="#FFC61A" />
        <path d="M34 36 49 28.500 68 38 53 45.500Z" fill="#fff" fill-opacity=".85" />
        <path d="M16 36 48 20" stroke="#fff" stroke-opacity=".8" stroke-width="2" stroke-linecap="round" />
    </svg>
</template>
