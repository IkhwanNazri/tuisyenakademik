<script setup>
import { computed, ref, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'
import Sidebar from '../Components/Sidebar.vue'
import Header from '../Components/Header.vue'
import NavAdmin from '../Components/NavAdmin.vue'
import NavGuru from '../Components/NavGuru.vue'
import NavIbuBapa from '../Components/NavIbuBapa.vue'
import AlertKelas from '../Components/AlertKelas.vue'

// Rangka semua halaman selepas login: latar, sidebar (desktop), header, nav bawah (mobile).
// fokus: halaman bayar di telefon, tanpa nav bawah supaya butang utama duduk di zon ibu jari
defineProps({
    title: { type: String, default: '' },
    fokus: { type: Boolean, default: false },
    tanpaAlert: { type: Boolean, default: false }, // halaman papar peringatan kelas sendiri
    penuh: { type: Boolean, default: false }, // halaman lukis kepala sendiri, tepi ke tepi
})

const flash = computed(() => usePage().props.flash ?? {})
// Kira setiap jawapan server, supaya mesej yang sama muncul semula jika tindakan diulang
const giliran = ref(0)
watch(flash, () => { giliran.value++ })

// Nav bawah telefon ikut role: staf = admin dan superadmin (NavAdmin), guru (NavGuru), ibu bapa (NavIbuBapa)
const role = computed(() => usePage().props.auth.user.role)
const ibuBapa = computed(() => role.value === 'user')
const guru = computed(() => role.value === 'guru')
const staf = computed(() => !ibuBapa.value && !guru.value)
</script>

<template>
    <div class="relative isolate flex h-[100dvh] overflow-hidden bg-[#F3EFFA] dark:bg-[#0F0E17]">
        <!-- Latar: bulatan warna -> tabir putih -> corak bintik (mod cerah sahaja) -->
        <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden dark:hidden" aria-hidden="true">
            <span class="absolute -left-32 -top-24 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,#A855F7_0%,rgba(168,85,247,.7)_35%,rgba(168,85,247,0)_70%)]"></span>
            <span class="absolute -left-24 top-[45%] h-[420px] w-[420px] rounded-full bg-[radial-gradient(circle,#22D3EE_0%,rgba(34,211,238,.6)_35%,rgba(34,211,238,0)_70%)]"></span>
            <span class="absolute left-[30%] -top-40 h-[640px] w-[640px] rounded-full bg-[radial-gradient(circle,#8B5CF6_0%,rgba(139,92,246,.6)_35%,rgba(139,92,246,0)_70%)]"></span>
            <span class="absolute -bottom-[200px] -right-[180px] h-[720px] w-[720px] rounded-full bg-[radial-gradient(circle,#38BDF8_0%,rgba(56,189,248,.6)_35%,rgba(56,189,248,0)_70%)]"></span>
            <span class="absolute -bottom-32 left-[2%] h-[460px] w-[460px] rounded-full bg-[radial-gradient(circle,#6366F1_0%,rgba(99,102,241,.65)_35%,rgba(99,102,241,0)_70%)]"></span>
            <div class="absolute inset-0 bg-white/45"></div>
            <div class="absolute inset-0 opacity-70 [background-size:20px_20px] bg-[radial-gradient(#b8b2c8_1px,transparent_1px)]"></div>
        </div>

        <Sidebar />

        <main class="relative flex flex-1 flex-col overflow-hidden">
            <Header v-if="!penuh" :title="title" class="relative z-20 w-full shrink-0 py-4" />

            <div class="relative z-10 flex-1 min-h-0 overflow-y-auto" :class="[penuh ? '' : 'space-y-5 px-4 sm:px-6 lg:px-8', penuh ? '' : fokus ? 'md:pb-6' : 'pb-32 md:pb-6']">
                <p v-if="flash.success" :key="`ya-${giliran}`" role="status" :class="penuh && (staf ? 'terapung hilang' : 'm-4')" class="rounded-lg border border-green-400 bg-green-100 p-4 text-sm font-semibold text-green-700">{{ flash.success }}</p>
                <p v-if="flash.error" :key="`ralat-${giliran}`" role="alert" :class="penuh && (staf ? 'terapung' : 'm-4')" class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">{{ flash.error }}</p>

                <slot />
            </div>

            <footer class="relative hidden md:block z-10 shrink-0 px-4 py-3 text-center text-[13px] text-gray-700 dark:text-[#C9C4DE]">
                Hak Cipta Terpelihara 2026 Pusat Tuisyen Akademik Terbilang.
            </footer>
        </main>

        <NavAdmin v-if="staf && !fokus" />
        <NavGuru v-if="guru && !fokus" />
        <NavIbuBapa v-if="ibuBapa" :papar="!fokus" />
        <AlertKelas v-if="ibuBapa" :timbul="!tanpaAlert" />
    </div>
</template>

<style scoped>
/* Halaman admin di telefon: mesej terapung di atas, tidak menolak kepala ungu ke bawah */
.terapung { position: fixed; z-index: 50; left: 16px; right: 16px; top: max(env(safe-area-inset-top), 12px); border-radius: 18px; box-shadow: 0 16px 30px -14px rgba(30, 10, 80, .6); }
.hilang { animation: hilang 5s ease-in forwards; }
@keyframes hilang { 0%, 92% { opacity: 1; visibility: visible; } 100% { opacity: 0; visibility: hidden; } }
</style>
