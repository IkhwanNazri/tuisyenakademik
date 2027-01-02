<script setup>
/**
 * Nav bawah admin dan superadmin (telefon sahaja): Home, Daftar, Imbas, Pelajar, Menu.
 * Menu membuka helaian dengan semua halaman. Boleh dibuka dari tempat lain: window.dispatchEvent(new Event('buka-menu'))
 */
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import { ikonPelajar, ikonPetak, ikonQr, ikonRumah, ikonTambahOrang } from '../ikon/biskit.js'
import Helaian from './Helaian.vue'
import IkonMenu from './IkonMenu.vue'
import NavBawah from './NavBawah.vue'
import { KAD_SETTING, MENU_IMBAS, menuAktif, menuRata } from './menu.js'

const page = usePage()
const semua = computed(() => menuRata(page.props.auth.user.role))

const helaian = ref(null)
const buka = () => helaian.value.buka()

const TERUS = ['/panel', '/panel/pendaftaran', MENU_IMBAS.href, '/panel/pelajar'] // ada butang sendiri

const pautan = computed(() => [
    { label: 'Home', href: '/panel', ikon: ikonRumah },
    { label: 'Daftar', href: '/panel/pendaftaran', ikon: ikonTambahOrang },
    { label: 'Imbas', href: MENU_IMBAS.href, ikon: ikonQr, tengah: true },
    { label: 'Pelajar', href: '/panel/pelajar', ikon: ikonPelajar },
    { label: 'Menu', ikon: ikonPetak, tekan: buka, dalam: [...semua.value, ...KAD_SETTING].map((m) => m.href).filter((h) => !TERUS.includes(h)) },
])

onMounted(() => window.addEventListener('buka-menu', buka))
onBeforeUnmount(() => window.removeEventListener('buka-menu', buka))
</script>

<template>
    <div>
        <NavBawah :pautan="pautan" />

        <Helaian ref="helaian" tajuk="Menu">
            <nav aria-label="Semua halaman" class="grid grid-cols-3 gap-2.5">
                <component
                    :is="m.inertia ? Link : 'a'" v-for="m in semua" :key="m.href" :href="m.href"
                    :aria-current="menuAktif(m, page.url) ? 'page' : undefined"
                    class="flex min-h-[92px] flex-col items-center justify-center gap-2 rounded-3xl px-1 py-3 text-center text-[13px] font-semibold leading-tight active:scale-[.95]"
                    :class="menuAktif(m, page.url) ? 'bg-[#E4D9F8] text-purple-900 dark:bg-white/20 dark:text-white' : 'bg-[#F3EFFA] dark:bg-white/5'"
                    @click="helaian.tutup()"
                >
                    <IkonMenu :nama="m.ikon" hias :saiz="42" />
                    {{ m.label }}
                </component>
            </nav>
            <button type="button" class="mt-4 h-12 w-full rounded-full font-semibold text-[#C4183C] ring-1 ring-rose-200 active:scale-[.98] dark:text-rose-300 dark:ring-white/10" @click="router.post('/logout')">Log keluar</button>
        </Helaian>
    </div>
</template>
