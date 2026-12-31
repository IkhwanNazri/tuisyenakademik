<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import IkonMenu from './IkonMenu.vue'
import { menuRata } from './menu.js'

// Tab bar kaca terapung di telefon. Item kedua jadi butang bulat terangkat di tengah.
const page = usePage()
const menu = computed(() => menuRata(page.props.auth.user.role).slice(0, 3))
const aktif = (href) => page.url === href || page.url.startsWith(href + '?')
</script>

<template>
    <nav class="pointer-events-none fixed inset-x-0 bottom-0 z-50 mx-auto max-w-md px-4 pb-[max(env(safe-area-inset-bottom),12px)]">
        <ul class="pointer-events-auto grid grid-cols-3 items-end rounded-[50px] bg-white/70 px-4 pb-2 pt-2 ring-1 ring-white shadow-[0_-4px_30px_rgba(27,58,107,0.10)] dark:bg-[#1A1826]/90 dark:ring-white/[.06]">
            <li v-for="(m, i) in menu" :key="m.href">
                <a :href="m.href" class="flex flex-col items-center gap-1 text-[11px] font-semibold transition active:scale-95"
                   :class="aktif(m.href) ? 'text-violet-700 dark:text-violet-300' : 'text-slate-500 dark:text-slate-400'">
                    <!-- Butang tengah terangkat -->
                    <span v-if="i === 1" class="-mt-9 grid size-20 place-items-center rounded-full bg-gradient-to-r from-blue-600 to-violet-800 p-5 text-white shadow-lg shadow-purple-900/30 ring-1 ring-[#f4f8fe]">
                        <IkonMenu :nama="m.ikon" />
                    </span>
                    <span v-else class="grid size-6 place-items-center"><IkonMenu :nama="m.ikon" /></span>
                    {{ m.label }}
                </a>
            </li>
        </ul>
    </nav>
</template>
