<script setup>
import { computed, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'
import SidebarLink from './SidebarLink.vue'
import IkonMenu from './IkonMenu.vue'
import SidebarKumpulan from './SidebarKumpulan.vue'
import { LABEL_ROLE, menuUntuk } from './menu.js'

// Sidebar desktop: boleh dikecilkan (togol). Gaya sama dengan sistem laporan pegawai bertugas.
const page = usePage()
const user = computed(() => page.props.auth.user)
const menu = computed(() => menuUntuk(user.value.role))
const bilMenu = computed(() => page.props.bilMenu ?? {})
const open = ref(true)
const logoUrl = '/images/logo-pwa.webp' // dalam folder public/

const aktif = (href) => page.url.split('?')[0] === href
</script>

<template>
    <div
        :class="open ? 'w-[264px] rounded-[28px] my-3 ml-3' : 'w-[104px] rounded-[2.5rem] mx-2 my-2 items-center'"
        class="hidden md:flex flex-col h-[calc(100%-1.5rem)] py-5 sidebar-kaca text-[#2A2440] dark:text-[#EEEBFA] shrink-0"
    >
        <!-- Logo + butang togol -->
        <div class="relative flex w-full flex-col items-center px-2">
            <a href="/">
                <img :src="logoUrl" alt="Logo" :class="open ? 'h-12 mb-1.5' : 'h-10 mb-3'" class="mx-auto object-contain">
                <p v-show="open" class="label-muncul text-center text-[15px] font-semibold tracking-tight">
                    Pusat Tuisyen<br>Akademik Terbilang
                </p>
            </a>

            <button
                @click="open = !open"
                :class="open ? 'absolute -top-4 right-3 z-20' : 'relative mt-1'"
                class="togol-kilat"
                title="Togol sidebar"
            >
                <svg viewBox="0 0 24 24" fill="currentColor" class="relative size-5 transition-transform duration-200" :class="open && 'rotate-180'">
                    <path d="M9 5l7 7-7 7-1.5-1.5L13 12 7.5 6.5 9 5Z" />
                </svg>
            </button>
        </div>

        <!-- Menu -->
        <div class="tanpa-skrol mt-4 flex w-full flex-1 flex-col justify-between overflow-y-auto overflow-x-hidden" :class="open ? 'px-4' : 'px-2'">
            <nav class="flex flex-col space-y-1.5" :class="!open && 'items-center'">
                <template v-for="item in menu" :key="item.href ?? item.kumpulan">
                    <SidebarKumpulan v-if="item.kumpulan" :kumpulan="item" :open="open" :aktif="aktif" :bil-menu="bilMenu" />

                    <SidebarLink
                        v-else
                        :href="item.href" :label="item.label" :inertia="item.inertia"
                        :active="aktif(item.href)" :open="open"
                    >
                        <IkonMenu :nama="item.ikon" hias :saiz="open ? 30 : 34" />
                    </SidebarLink>
                </template>
            </nav>

            <!-- Pengguna + log keluar -->
            <div class="mt-4 space-y-1.5" :class="!open && 'flex flex-col items-center'">
                <div v-show="open" class="label-muncul px-2 pb-1">
                    <p class="truncate text-sm font-semibold">{{ user.name }}</p>
                    <p class="text-xs text-[#8C86A3]">{{ LABEL_ROLE[user.role] }}</p>
                </div>
                <SidebarLink href="/logout" method="post" label="Log keluar" short-label="Keluar" danger :open="open">
                    <IkonMenu nama="keluar" hias :saiz="open ? 30 : 34" />
                </SidebarLink>
            </div>
        </div>
    </div>
</template>
