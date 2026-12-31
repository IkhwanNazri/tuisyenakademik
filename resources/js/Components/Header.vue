<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import ButangLoceng from './ButangLoceng.vue'
import { useTema } from '../composables/useTema.js'
import { LABEL_ROLE } from './menu.js'

// Bar atas: tajuk halaman, butang tukar tema (cerah/gelap) dan nama pengguna.
defineProps({ title: { type: String, default: '' } })

const user = computed(() => usePage().props.auth.user)
const { gelap, tukar } = useTema()
const menu = ref(null)

// Tekan di luar menu = tutup
const tutupJikaLuar = (e) => {
    if (!menu.value?.contains(e.target)) menu.value.open = false
}
onMounted(() => document.addEventListener('click', tutupJikaLuar))
onBeforeUnmount(() => document.removeEventListener('click', tutupJikaLuar))

const inisial = computed(() => user.value.name.trim().charAt(0).toUpperCase())
</script>

<template>
    <header class="flex items-center gap-3 px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold text-[#2A2440] dark:text-[#EEEBFA]">{{ title }}</h1>

        <div class="ml-auto flex items-center gap-3">
            <button
                @click="tukar"
                class="togol-kilat relative"
                :title="gelap ? 'Mod cerah' : 'Mod gelap'"
            >
                <svg viewBox="0 0 24 24" fill="currentColor" class="relative size-5">
                    <path v-if="gelap" d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm-1-5h2v3h-2V2Zm0 17h2v3h-2v-3ZM2 11h3v2H2v-2Zm17 0h3v2h-3v-2Z" />
                    <path v-else d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
                </svg>
            </button>

            <ButangLoceng v-if="user.role === 'user'" class="!rounded-full bg-white/85 text-purple-800 dark:bg-[#1A1826] dark:text-purple-300" />

            <!-- Menu profil -->
            <details ref="menu" class="relative" @keydown.esc="menu.open = false">
                <summary class="flex min-h-11 cursor-pointer list-none items-center gap-2 rounded-full bg-white/85 py-1.5 pl-1.5 pr-1.5 ring-1 ring-white dark:bg-[#1A1826] dark:ring-white/[.06] sm:pr-4 [&::-webkit-details-marker]:hidden" aria-label="Menu profil">
                    <span class="grid size-8 place-items-center rounded-full bg-gradient-to-br from-[#9F7AEA] to-[#5B21B6] text-xs font-bold text-white">{{ inisial }}</span>
                    <span class="hidden text-sm font-medium text-[#3A3556] dark:text-[#C9C4DE] sm:block">{{ user.name }}, {{ LABEL_ROLE[user.role] }}</span>
                </summary>
                <div class="absolute right-0 top-[calc(100%+8px)] w-52 rounded-3xl bg-white p-2 text-sm font-medium shadow-[0_24px_60px_-20px_rgba(60,35,130,.55)] ring-1 ring-[#EDE7FB] dark:bg-[#1A1826] dark:text-[#EEEBFA] dark:ring-white/10">
                    <Link href="/profile" class="flex min-h-11 items-center rounded-2xl px-4 hover:bg-[#F3EFFA] dark:hover:bg-white/5">Profil</Link>
                    <button type="button" class="flex min-h-11 w-full items-center rounded-2xl px-4 text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-white/5" @click="router.post('/logout')">Log keluar</button>
                </div>
            </details>
        </div>
    </header>
</template>
