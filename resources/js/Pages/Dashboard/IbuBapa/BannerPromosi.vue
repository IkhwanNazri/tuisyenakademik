<script setup>
// Banner dari admin (/panel/banner). Lebih daripada satu = leret ke tepi, dengan titik penunjuk.
import { computed, ref } from 'vue'
import { faChevronRight } from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import LukisanBuku from './LukisanBuku.vue'

const props = defineProps({ senarai: { type: Array, required: true } }) // [{ id, label, tajuk, teks, pautan, gambar }]

const jalur = ref(null)
const semasa = ref(0)
const banyak = computed(() => props.senarai.length > 1)

const kira = () => {
    const el = jalur.value
    semasa.value = Math.round(el.scrollLeft / el.clientWidth)
}
const pergi = (i) => jalur.value.scrollTo({ left: i * jalur.value.clientWidth, behavior: 'smooth' })
const luar = (pautan) => /^https?:/.test(pautan)
</script>

<template>
    <section v-if="senarai.length" aria-label="Pengumuman">
        <div ref="jalur" class="tanpa-skrol flex snap-x snap-mandatory gap-3 overflow-x-auto" @scroll.passive="kira">
            <component
                :is="b.pautan ? 'a' : 'div'" v-for="b in senarai" :key="b.id"
                :href="b.pautan || undefined" :target="b.pautan && luar(b.pautan) ? '_blank' : undefined" rel="noopener"
                class="banner relative isolate flex min-h-[150px] w-full shrink-0 snap-center items-center overflow-hidden p-5 text-white"
            >
                <div class="w-[60%]">
                    <p v-if="b.label" class="mb-2 inline-block rounded-full bg-white px-3 py-1 text-xs font-semibold text-purple-900">{{ b.label }}</p>
                    <h2 class="break-words text-xl font-bold leading-tight tracking-tight">{{ b.tajuk }}</h2>
                    <p v-if="b.teks" class="mt-1.5 text-sm leading-snug text-white/90">{{ b.teks }}</p>
                </div>
                <img v-if="b.gambar" :src="b.gambar" alt="" class="absolute inset-y-0 right-0 -z-10 h-full w-[52%] object-cover [mask-image:linear-gradient(90deg,transparent,#000_38%)]">
                <LukisanBuku v-else class="absolute -bottom-1 right-2 -z-10 h-[78%] w-auto" />
                <span v-if="b.pautan" class="absolute bottom-4 right-4 grid size-9 place-items-center rounded-full bg-white text-purple-900 shadow-lg" aria-hidden="true"><FontAwesomeIcon :icon="faChevronRight" class="text-sm" /></span>
            </component>
        </div>
        <div v-if="banyak" class="mt-1 flex justify-center">
            <button v-for="(b, i) in senarai" :key="b.id" type="button" class="grid h-8 w-6 place-items-center" :aria-label="`Banner ${i + 1}`" :aria-current="i === semasa" @click="pergi(i)">
                <span class="h-2 rounded-full transition-[width,background-color] duration-300" :class="i === semasa ? 'w-5 bg-purple-800 dark:bg-violet-400' : 'w-2 bg-purple-900/25 dark:bg-white/25'"></span>
            </button>
        </div>
    </section>
</template>

<style scoped>
.banner { border-radius: 28px; background: radial-gradient(90% 120% at 100% 0%, #9B5DE5, transparent 65%), linear-gradient(120deg, #4C1597, #6D28C9); transition: transform .15s ease-out; }
a.banner:active { transform: scale(.98); }
a.banner:focus-visible { outline: 3px solid #A78BFA; outline-offset: -3px; }
@supports (corner-shape: squircle) { .banner { border-radius: 50px; corner-shape: squircle; } }
</style>
