<script setup>
// Kertas resit satu bulan. Tepi bawah bergerigi macam resit kedai.
import { computed } from 'vue'
import { rm } from '../../composables/format.js'
import { dariKunci, namaPendek } from '../../composables/kelas.js'

const props = defineProps({
    tajuk: { type: String, required: true },
    senarai: { type: Array, required: true },
})

const jumlah = computed(() => props.senarai.filter((b) => b.status === 'success').reduce((n, b) => n + b.jumlah, 0))
const hari = (tarikh) => dariKunci(tarikh).toLocaleDateString('ms-MY', { day: 'numeric', month: 'short' })
</script>

<template>
    <section class="bayang">
        <div class="resit px-5 pb-8 pt-5">
            <h2 class="text-lg font-bold tracking-tight">{{ tajuk }}</h2>

            <ul class="mt-2">
                <li v-for="b in senarai" :key="b.id" class="putus py-3.5">
                    <div class="flex items-baseline justify-between gap-3">
                        <p class="min-w-0 font-semibold">{{ b.keterangan }}</p>
                        <p class="shrink-0 font-semibold tabular-nums">{{ rm(b.jumlah) }}</p>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <p class="min-w-0 text-sm text-[#5F5A75] dark:text-[#B4AFCA]">{{ b.pelajar ? `${namaPendek(b.pelajar)}, ` : '' }}{{ hari(b.tarikh) }}</p>
                        <a v-if="b.status === 'success'" :href="`/transaction/${b.id}/pdf`" target="_blank" rel="noopener" class="-my-1 grid h-11 shrink-0 place-items-center text-sm font-semibold text-purple-800 underline underline-offset-4 dark:text-purple-300">Resit</a>
                        <a v-else-if="b.status === 'pending' && b.bill_code" :href="`/bayar/${b.bill_code}`" class="my-1 grid h-11 shrink-0 place-items-center rounded-full bg-[#C4183C] px-5 text-sm font-semibold text-white active:scale-[.96]">Sambung bayar</a>
                        <p v-else class="text-sm font-medium text-[#C4183C] dark:text-rose-300">{{ b.status === 'pending' ? 'Belum dibayar' : 'Tidak berjaya' }}</p>
                    </div>
                </li>
            </ul>

            <p class="putus flex justify-between pt-3.5 text-lg font-bold"><span>Jumlah dibayar</span><span class="tabular-nums">{{ rm(jumlah) }}</span></p>
        </div>
    </section>
</template>

<style scoped>
.bayang { filter: drop-shadow(0 14px 16px rgba(60, 35, 130, .16)); }
.resit {
    border-radius: 22px 22px 0 0;
    background: #fff;
    -webkit-mask: conic-gradient(from -45deg at bottom, transparent, #000 1deg 89deg, transparent 90deg) bottom / 16px 100%;
    mask: conic-gradient(from -45deg at bottom, transparent, #000 1deg 89deg, transparent 90deg) bottom / 16px 100%;
}
.putus { border-top: 2px dashed #DDD5EC; }
.dark .bayang { filter: none; }
.dark .resit { background: #211E32; }
.dark .putus { border-color: #453F63; }
</style>
