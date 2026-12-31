<script setup>
import { computed, ref } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import IkonMenu from './IkonMenu.vue'
import { MENU_IMBAS, menuAktif, menuRata } from './menu.js'

// Admin dan superadmin sahaja. Tab bar kaca di telefon: Home, butang tengah terangkat, dan "Menu" untuk semua halaman lain.
const page = usePage()
const semua = computed(() => menuRata(page.props.auth.user.role))
const home = computed(() => semua.value[0])
const tengah = MENU_IMBAS
const buka = ref(false)

// Halaman yang tiada butang sendiri dibuka melalui "Menu"
const menuDipilih = computed(() => buka.value || ![home.value, tengah].some((m) => menuAktif(m, page.url)))

// Dipilih = ikon dan tulisan ungu tebal, dengan garis di tepi atas bar
const UNGU = 'font-bold text-[#5B21B6] dark:text-violet-300'
const KELABU = 'text-slate-500 dark:text-slate-400'
const GARIS = "relative before:absolute before:-top-2 before:left-1/2 before:h-[3px] before:w-8 before:-translate-x-1/2 before:bg-current before:content-['']"
const warna = (menu) => (menuAktif(menu, page.url) ? UNGU : KELABU)
const homeDipilih = computed(() => menuAktif(home.value, page.url) && !buka.value)
</script>

<template>
    <div>
        <!-- Panel semua menu -->
        <div v-if="buka" class="fixed inset-0 z-40 bg-black/40" @click="buka = false">
            <div class="absolute inset-x-0 bottom-0 rounded-t-[28px] bg-white p-5 pb-36 dark:bg-[#1A1826]" @click.stop>
                <div class="grid grid-cols-3 gap-3">
                    <component
                        :is="m.inertia ? Link : 'a'"
                        v-for="m in semua" :key="m.href" :href="m.href"
                        class="flex flex-col items-center gap-2 rounded-2xl bg-[#F3EFFA] p-3 text-center text-xs font-semibold dark:bg-white/5"
                        :class="warna(m)"
                    >
                        <IkonMenu :nama="m.ikon" hias :saiz="44" />
                        {{ m.label }}
                    </component>
                </div>
                <button type="button" class="mt-4 w-full rounded-full py-3 text-sm font-semibold text-rose-600 ring-1 ring-rose-200" @click="router.post('/logout')">
                    Log keluar
                </button>
            </div>
        </div>

        <nav class="pointer-events-none fixed inset-x-0 bottom-0 z-50 mx-auto max-w-md px-4 pb-[max(env(safe-area-inset-bottom),12px)]">
            <div class="pointer-events-auto grid grid-cols-3 items-end rounded-[50px] bg-white/90 px-4 py-2 text-[11px] font-semibold shadow-[0_-4px_30px_rgba(27,58,107,0.10)] ring-1 ring-white dark:bg-[#232033] dark:ring-white/[.06]">
                <component :is="home.inertia ? Link : 'a'" :href="home.href" class="flex min-h-12 flex-col items-center justify-center gap-1" :class="homeDipilih ? [UNGU, GARIS] : KELABU">
                    <span class="size-6"><IkonMenu :nama="home.ikon" /></span>
                    {{ home.label }}
                </component>

                <component :is="tengah.inertia ? Link : 'a'" :href="tengah.href" class="flex flex-col items-center gap-1" :class="warna(tengah)">
                    <span class="-mt-9 grid size-20 place-items-center rounded-full bg-gradient-to-r from-blue-600 to-violet-800 p-5 text-white shadow-lg ring-1 ring-[#f4f8fe]">
                        <IkonMenu :nama="tengah.ikon" />
                    </span>
                    {{ tengah.label }}
                </component>

                <button type="button" class="flex min-h-12 flex-col items-center justify-center gap-1" :class="menuDipilih ? [UNGU, GARIS] : KELABU" :aria-expanded="buka" @click="buka = !buka">
                    <span class="size-6"><IkonMenu nama="urus" /></span>
                    Menu
                </button>
            </div>
        </nav>
    </div>
</template>
