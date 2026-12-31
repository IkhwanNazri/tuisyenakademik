<script setup>
// Kehadiran bulan ini: bilangan hadir dan tarikh terkini
import { faCircleCheck } from '@fortawesome/free-solid-svg-icons'
import IkonHias from '../../../Components/IkonHias.vue'

defineProps({ kehadiran: { type: Object, required: true } }) // { hadir, kelas, terkini: [{ tarikh, masa }] }

const tarikh = (nilai) => new Date(`${nilai}T00:00:00`).toLocaleDateString('ms-MY', { weekday: 'long', day: 'numeric', month: 'long' })
</script>

<template>
    <div>
        <p v-if="!kehadiran.kelas && !kehadiran.hadir" class="font-medium">Belum ada kelas bulan ini sejak mendaftar.</p>
        <p v-else><span class="text-3xl font-semibold tabular-nums">{{ kehadiran.hadir }}</span> daripada {{ kehadiran.kelas }} kelas bulan ini</p>
        <p v-if="kehadiran.kelas && !kehadiran.terkini.length" class="mt-3 text-sm text-[#6B6680] dark:text-[#A9A4C0]">Belum ada rekod kehadiran bulan ini.</p>
        <ul v-if="kehadiran.terkini.length" class="mt-3 space-y-2">
            <li v-for="k in kehadiran.terkini" :key="k.tarikh" class="flex items-center gap-3 text-sm">
                <IkonHias :ikon="faCircleCheck" tema="hijau" :saiz="32" />
                <span class="flex-1 font-medium">{{ tarikh(k.tarikh) }}</span>
                <span class="tabular-nums text-[#6B6680] dark:text-[#A9A4C0]">{{ k.masa }}</span>
            </li>
        </ul>
    </div>
</template>
