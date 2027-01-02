<script setup>
// Kepala ungu: butang kembali, tajuk, bar langkah kaca dan lengkung kuning.
defineProps({
    tajuk: { type: String, required: true },
    nota: { type: String, default: '' },
    senarai: { type: Array, required: true }, // ['Kelas', 'Pelajar', 'Penjaga']
    langkah: { type: Number, required: true },
    hias: { type: Boolean, default: false },  // tunjuk gambar pelajar
})
defineEmits(['pergi', 'kembali'])

const logo = '/images/logo-pwa.webp'
const gambar = '/images/pelajar-daftar.webp'
</script>

<template>
    <header class="kilat-ungu relative overflow-hidden pb-10 text-white">
        <!-- Desktop: butang kembali di hujung, tajuk turun sebaris dengan isi borang -->
        <div class="flex flex-wrap items-center gap-3 px-4 pt-3 sm:px-8 lg:px-6 lg:pt-6">
            <button type="button" class="balik squircle [--jejari:14px] kaca-gelap grid size-11 shrink-0 place-items-center" aria-label="Kembali" @click="$emit('kembali')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="size-5" aria-hidden="true"><path d="m15 5-7 7 7 7" /></svg>
            </button>
            <a v-if="hias" href="/" class="flex items-center gap-2.5 lg:hidden">
                <img :src="logo" alt="" class="h-11 brightness-0 invert">
                <span class="text-sm font-semibold leading-tight">Pusat Tuisyen<br>Akademik Terbilang</span>
            </a>
            <div v-else class="min-w-0 lg:mx-auto lg:max-w-3xl lg:basis-full lg:px-8">
                <h1 tabindex="-1" class="tajuk-halaman text-[1.375rem] font-bold leading-tight tracking-[-.02em] outline-none sm:text-3xl">{{ tajuk }}</h1>
                <p class="text-[.9375rem] leading-snug text-[#E4DBF8]">{{ nota }}</p>
            </div>
        </div>

        <div class="mx-auto max-w-3xl px-4 pt-2 sm:px-8">
            <div v-if="hias" class="relative flex min-h-[7.5rem] items-center sm:min-h-[11rem]">
                <div class="w-[47%] min-w-0 pb-4">
                    <h1 tabindex="-1" class="tajuk-halaman text-balance text-[1.625rem] font-bold max-[359px]:text-[1.375rem] leading-[1.15] tracking-[-.02em] outline-none sm:text-4xl">{{ tajuk }}</h1>
                    <p class="mt-1 text-[.9375rem] text-[#E4DBF8]">{{ nota }}</p>
                </div>
                <!-- Bahagian bawah gambar tersorok di belakang bar langkah -->
                <img :src="gambar" alt="" width="840" height="560" class="absolute -bottom-5 -right-2 w-[58%] max-w-[19rem]">
            </div>

            <nav class="squircle [--jejari:22px] kaca-gelap relative mt-1 px-2 pb-2 pt-2.5" aria-label="Langkah pendaftaran">
                <ol class="flex">
                    <li v-for="(nama, i) in senarai" :key="nama" class="relative flex-1">
                        <span v-if="i > 0" class="absolute right-1/2 top-[1.0625rem] h-0.5 w-full -translate-y-1/2" :class="i < langkah ? 'bg-[#FFD328]' : 'bg-white/30'" aria-hidden="true"></span>
                        <button type="button" class="langkah relative z-10 flex w-full flex-col items-center gap-1" :disabled="i + 1 >= langkah" :aria-current="i + 1 === langkah ? 'step' : undefined" @click="$emit('pergi', i + 1)">
                            <span class="bulatan grid size-[2.125rem] place-items-center rounded-full text-[.9375rem] font-bold" :class="i < langkah ? 'kilat-kuning text-[#24124F]' : 'bg-[#7A58D2] text-white'">
                                <svg v-if="i + 1 < langkah" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5" /></svg>
                                <template v-else>{{ i + 1 }}</template>
                            </span>
                            <span class="text-sm" :class="i + 1 === langkah ? 'font-semibold text-[#FFD328]' : 'text-[#E4DBF8]'">{{ nama }}</span>
                        </button>
                    </li>
                </ol>
            </nav>
        </div>

        <svg class="absolute inset-x-0 -bottom-px h-10 w-full" viewBox="0 0 400 40" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 22C70 2 130 6 205 20s135 12 195-12v32H0Z" fill="#FFD328" />
            <path d="M0 30C70 10 130 14 205 27s135 12 195-9v22H0Z" fill="#EFE8FD" />
        </svg>
    </header>
</template>

<style scoped>
.balik { transition: transform .12s ease-out; }
.balik:active { transform: scale(.92); }
.balik:focus-visible,
.langkah:focus-visible { outline: 3px solid #FFD328; outline-offset: 3px; }
.bulatan { transition: background-color .2s ease, transform .12s ease-out; }
.langkah:not(:disabled):active .bulatan { transform: scale(.92); }
</style>
