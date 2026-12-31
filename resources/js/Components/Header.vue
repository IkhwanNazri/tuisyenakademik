<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { useTema } from '../composables/useTema.js'
import { LABEL_ROLE } from './menu.js'

// Bar atas: tajuk halaman, butang tukar tema (cerah/gelap) dan nama pengguna.
defineProps({ title: { type: String, default: '' } })

const user = computed(() => usePage().props.auth.user)
const { gelap, tukar } = useTema()
const inisial = computed(() => user.value.name.trim().charAt(0).toUpperCase())
</script>

<template>
    <header class="flex items-center gap-3 px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold text-[#2A2440] dark:text-[#EEEBFA]">{{ title }}</h1>

        <div class="ml-auto flex items-center gap-3">
            <button
                @click="tukar"
                class="togol-kilat !static"
                :title="gelap ? 'Mod cerah' : 'Mod gelap'"
            >
                <svg viewBox="0 0 24 24" fill="currentColor" class="relative size-5">
                    <path v-if="gelap" d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm-1-5h2v3h-2V2Zm0 17h2v3h-2v-3ZM2 11h3v2H2v-2Zm17 0h3v2h-3v-2Z" />
                    <path v-else d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
                </svg>
            </button>

            <div class="flex items-center gap-2 rounded-full bg-white/85 py-1.5 pl-1.5 pr-4 ring-1 ring-white dark:bg-[#1A1826] dark:ring-white/[.06]">
                <span class="grid size-8 place-items-center rounded-full bg-gradient-to-br from-[#9F7AEA] to-[#5B21B6] text-xs font-bold text-white">
                    {{ inisial }}
                </span>
                <span class="hidden text-sm font-medium text-[#3A3556] dark:text-[#C9C4DE] sm:block">
                    {{ user.name }} · {{ LABEL_ROLE[user.role] }}
                </span>
            </div>
        </div>
    </header>
</template>
