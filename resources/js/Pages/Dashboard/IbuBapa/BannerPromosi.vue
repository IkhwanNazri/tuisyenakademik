<script setup>
// Carousel banner dari admin (/panel/banner). Bertukar sendiri setiap 5 saat; sentuh = berhenti sekejap.
import { computed } from 'vue'
import KandunganBanner from './KandunganBanner.vue'
import PenunjukCarousel from './PenunjukCarousel.vue'
import { useCarousel } from '../../../composables/useCarousel.js'

const props = defineProps({ senarai: { type: Array, required: true } }) // [{ id, label, tajuk, teks, pautan, gambar }]

const bilangan = computed(() => props.senarai.length)
const { jalur, semasa, berhenti, kira, pergi, seterusnya, sentuhan } = useCarousel(() => bilangan.value)
const luar = (pautan) => /^https?:/.test(pautan)
</script>

<template>
    <section v-if="bilangan" aria-roledescription="carousel" aria-label="Pengumuman" class="relative text-white" v-on="sentuhan">
        <div ref="jalur" class="bingkai tanpa-skrol flex snap-x snap-mandatory overflow-x-auto" @scroll.passive="kira">
            <component
                :is="b.pautan ? 'a' : 'div'" v-for="b in senarai" :key="b.id"
                :href="b.pautan || undefined" :target="b.pautan && luar(b.pautan) ? '_blank' : undefined" rel="noopener" :aria-label="b.tajuk || 'Pengumuman'"
                class="banner relative isolate h-[136px] w-full shrink-0 snap-center overflow-hidden px-[18px] pt-4"
            >
                <KandunganBanner :banner="b" />
            </component>
        </div>
        <PenunjukCarousel v-if="bilangan > 1" class="absolute -bottom-px left-3.5" :bilangan="bilangan" :semasa="semasa" :berhenti="berhenti" @pergi="pergi" @seterusnya="seterusnya" />
    </section>
</template>

<style scoped>
/* Bucu kiri bawah sengaja tajam sedikit */
.bingkai { border-radius: 28px 28px 28px 8px; }
.banner { background: #5B21B6; }
a.banner:focus-visible { outline: 3px solid #FFD84D; outline-offset: -4px; }
@supports (corner-shape: squircle) { .bingkai { border-radius: 48px 48px 48px 14px; corner-shape: squircle; } }
</style>
