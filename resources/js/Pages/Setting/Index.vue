<script setup>
// Halaman Setting admin: satu kad untuk setiap halaman. Senarai kad: KAD_SETTING dalam Components/menu.js
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'
import IkonMenu from '../../Components/IkonMenu.vue'
import { KAD_SETTING } from '../../Components/menu.js'
</script>

<template>
    <Head title="Setting" />

    <AppLayout title="Setting">
        <nav aria-label="Setting" class="grid grid-cols-2 gap-3.5 text-[#2A2440] dark:text-[#EEEBFA] sm:gap-5 lg:grid-cols-3">
            <Link v-for="k in KAD_SETTING" :key="k.href" :href="k.href" class="kad-kilat kad-setting flex flex-col items-start p-5 sm:p-7">
                <IkonMenu :nama="k.ikon" hias :saiz="60" />
                <span class="mt-5 text-lg font-semibold leading-tight sm:text-xl">{{ k.label }}</span>
                <span class="mt-1 text-pretty text-sm leading-snug text-[#5F5A75] dark:text-[#B4AFCA]">{{ k.teks }}</span>
            </Link>
        </nav>
    </AppLayout>
</template>

<style scoped>
.kad-setting { transition: transform .15s ease-out; }
.kad-setting:active { transform: scale(.96); }
.kad-setting:focus-visible { outline: 3px solid #A78BFA; outline-offset: 2px; }
@media (hover: hover) { .kad-setting:hover { transform: translateY(-3px); } .kad-setting:active { transform: scale(.98); } }
@media (prefers-reduced-motion: reduce) { .kad-setting { transition: none; } }
</style>
