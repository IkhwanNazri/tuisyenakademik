<script setup>
// Bar bawah telefon: 5 butang, yang di tengah bulat dan terangkat. Dipakai NavIbuBapa dan NavGuru.
import { Link, usePage } from '@inertiajs/vue3'
import Ikon from './Ikon.vue'

defineProps({
    // dalam = halaman lain yang turut menyalakan butang ini
    pautan: { type: Array, required: true }, // [{ label, ikon, href | tekan, tengah, dalam }]
})

const page = usePage()
const aktif = (p) => [p.href, ...(p.dalam ?? [])].includes(page.url.split('?')[0])

const gaya = (p) => {
    if (p.tengah) return 'butang-qr font-semibold text-white'
    return aktif(p) ? 'h-14 dipilih font-bold text-[#5B21B6] dark:text-violet-300' : 'h-14 font-semibold text-[#4A4566] dark:text-[#C9C4DE]'
}
</script>

<template>
    <nav aria-label="Menu bawah" class="bar fixed inset-x-0 bottom-0 z-40 px-2.5 pb-[max(env(safe-area-inset-bottom),14px)] pt-2 md:hidden">
        <div class="mx-auto grid max-w-md grid-cols-5 items-center">
            <component
                :is="p.href ? Link : 'button'" v-for="p in pautan" :key="p.label"
                :data-tour="`nav-${p.label}`" :href="p.href" :type="p.href ? undefined : 'button'" :aria-current="p.href && aktif(p) ? 'page' : undefined"
                class="butang flex flex-col items-center justify-center gap-1 text-xs"
                :class="gaya(p)"
                v-on="p.tekan ? { click: p.tekan } : {}"
            >
                <Ikon v-if="p.tengah" :ikon="p.ikon" class="text-2xl" />
                <Ikon v-else :ikon="p.ikon" :tebal="aktif(p) ? 2.4 : 1.75" class="ikon-nav text-[24px]" />
                {{ p.label }}
            </component>
        </div>
    </nav>
</template>

<style scoped>
/* Melekat di bawah skrin, tepi ke tepi */
.bar {
    border-radius: 30px 30px 0 0;
    background: #fff;
    box-shadow: 0 -10px 26px -18px rgba(60, 35, 130, .5);
}
.butang { border-radius: 20px; transition: transform .12s ease; }
.butang:active { transform: scale(.94); }
.butang:focus-visible { outline: 3px solid #A78BFA; outline-offset: -2px; }
/* Halaman yang dibuka: ikon dan tulisan ungu tebal, dengan garis di tepi atas bar */
.dipilih { position: relative; }
.dipilih::before { content: ''; position: absolute; top: -8px; left: 50%; width: 32px; height: 3px; margin-left: -16px; background: currentColor; animation: garis .25s cubic-bezier(.2, .9, .3, 1); }
.dipilih .ikon-nav { animation: lompat .3s cubic-bezier(.3, 1.5, .5, 1); }
@keyframes garis { from { transform: scaleX(0); } }
@keyframes lompat { from { transform: translateY(5px); } }
@media (prefers-reduced-motion: reduce) { .dipilih::before, .dipilih .ikon-nav { animation: none; } }
/* QR di tengah: bulat, separuh terkeluar. Gelang luar sama warna latar halaman */
.butang-qr {
    width: 72px;
    height: 72px;
    margin: -40px auto 0;
    border-radius: 50%;
    background: radial-gradient(75% 50% at 50% 8%, rgba(255, 255, 255, .5), transparent), #5B21B6;
    box-shadow: inset 0 -8px 14px -6px rgba(30, 6, 80, .6), 0 0 0 7px #F3EDFD;
}
.dark .bar { background: #232033; box-shadow: 0 -1px 0 rgba(255, 255, 255, .08); }
.dark .butang-qr { background: radial-gradient(75% 50% at 50% 8%, rgba(255, 255, 255, .4), transparent), #7C3AED; box-shadow: 0 0 0 7px #0F0E17; }
.butang-qr:focus-visible { outline-offset: 3px; }
</style>
