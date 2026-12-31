<script setup>
// Lima transaksi terkini dengan resit, batal dan sambung bayar
import { router } from '@inertiajs/vue3'
import { faBookOpen, faCalendarCheck, faUserPlus, faWallet } from '@fortawesome/free-solid-svg-icons'
import IkonHias from '../../../Components/IkonHias.vue'
import { rm } from '../../../composables/format.js'

defineProps({ transaksi: { type: Array, required: true } })

const IKON = {
    monthly: { ikon: faCalendarCheck, tema: 'ungu' },
    registration: { ikon: faUserPlus, tema: 'biru' },
    module: { ikon: faBookOpen, tema: 'kuning' },
}
const ikon = (jenis) => IKON[jenis] ?? { ikon: faWallet, tema: 'jambu' }
const tarikh = (nilai) => new Date(nilai).toLocaleDateString('ms-MY', { day: 'numeric', month: 'short', year: 'numeric' })

const batal = (t) => {
    if (confirm('Batal transaksi ini?')) router.delete(`/transaction/${t.id}`, { preserveScroll: true })
}
</script>

<template>
    <p v-if="!transaksi.length" class="py-6 text-center text-sm text-[#6B6680] dark:text-[#A9A4C0]">Tiada rekod bayaran lagi.</p>
    <ul v-else class="divide-y divide-[#EEEAF6] dark:divide-white/10">
        <li v-for="t in transaksi" :key="t.id" class="flex items-center gap-3 py-3">
            <IkonHias v-bind="ikon(t.type)" :saiz="42" />
            <div class="min-w-0 flex-1">
                <p class="font-medium">{{ t.keterangan }}</p>
                <p class="truncate text-sm text-[#6B6680] dark:text-[#A9A4C0]">{{ t.pelajar }}, {{ tarikh(t.tarikh) }}</p>
            </div>
            <div class="shrink-0 text-right">
                <p class="font-semibold tabular-nums">{{ rm(t.jumlah) }}</p>
                <a v-if="t.status === 'success'" :href="`/transaction/${t.id}/pdf`" target="_blank" class="text-sm font-medium text-purple-800 underline underline-offset-4 dark:text-purple-300">Resit</a>
                <p v-else class="flex justify-end gap-3 text-sm font-medium">
                    <button type="button" class="text-rose-600 underline underline-offset-4 dark:text-rose-400" @click="batal(t)">Batal</button>
                    <a :href="`/bayar/${t.bill_code}`" class="text-purple-800 underline underline-offset-4 dark:text-purple-300">Bayar</a>
                </p>
            </div>
        </li>
    </ul>
</template>
