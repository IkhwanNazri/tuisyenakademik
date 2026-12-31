<script setup>
import { ref } from 'vue'
import SidebarLink from './SidebarLink.vue'
import IkonMenu from './IkonMenu.vue'
import Ikon from './Ikon.vue'
import { ikonTurun } from '../ikon/biskit.js'

// Kumpulan menu boleh lipat, contoh: "Pelajar" > Pendaftaran, Senarai Pelajar, Senarai Kelas.
// Bila sidebar dikecilkan, tajuk kumpulan disembunyikan dan anak menu sentiasa nampak.
const props = defineProps({
    kumpulan: { type: Object, required: true }, // { kumpulan: 'Pelajar', anak: [...] }
    open: { type: Boolean, default: true },
    aktif: { type: Function, required: true },
    bilMenu: { type: Object, default: () => ({}) }, // { daftar: 35, pelajar: 19 }
})

// Buka terus kalau salah satu anak sedang aktif
const terbuka = ref(true)
</script>

<template>
    <div class="space-y-1.5" :class="!open && 'flex flex-col items-center'">
        <!-- Tajuk kumpulan + anak panah -->
        <button
            v-show="open"
            type="button"
            @click="terbuka = !terbuka"
            class="flex w-full items-center justify-between px-2 pt-3 pb-1 text-[11px] font-semibold uppercase tracking-[.08em] text-[#A6A1BA] dark:text-[#8F8AA8]"
        >
            {{ kumpulan.kumpulan }}
            <Ikon :ikon="ikonTurun" :tebal="2" class="text-base transition-transform" :class="terbuka && 'rotate-180'" />
        </button>

        <template v-if="terbuka || !open">
            <SidebarLink
                v-for="item in kumpulan.anak" :key="item.href"
                :href="item.href" :label="item.label" :inertia="item.inertia"
                :active="aktif(item)" :open="open"
                :bil="item.bil ? Number(bilMenu[item.bil] ?? 0) : 0"
            >
                <IkonMenu :nama="item.ikon" hias :saiz="open ? 30 : 34" />
            </SidebarLink>
        </template>
    </div>
</template>
