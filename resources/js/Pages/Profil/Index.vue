<script setup>
// Profil semua role: nama, emel, password, mod gelap, anak (ibu bapa) dan log keluar.
import { computed, onMounted, ref } from 'vue'
import { Head, router, useForm, usePage } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'
import Helaian from '../../Components/Helaian.vue'
import CaraPasangIphone from '../../Components/CaraPasangIphone.vue'
import Ikon from '../../Components/Ikon.vue'
import BarisProfil from './BarisProfil.vue'
import BorangProfil from './BorangProfil.vue'
import { LABEL_ROLE } from '../../Components/menu.js'
import { ikonBulan, ikonKeluar, ikonLoceng, ikonProfil, ikonRumah, ikonTambahOrang, ikonTanda } from '../../ikon/biskit.js'
import { useIsMobile } from '../../composables/useIsMobile.js'
import { useNotifikasi } from '../../composables/useNotifikasi.js'
import { usePasang } from '../../composables/usePasang.js'
import { useTema } from '../../composables/useTema.js'

const page = usePage()
const user = computed(() => page.props.auth.user)
const anak = computed(() => page.props.anakSaya ?? [])
const inisial = computed(() => user.value.name.trim().charAt(0).toUpperCase())

// Admin kekal guna kepala biasa kerana ada butang balik ke Setting
const telefon = useIsMobile()
const penuh = computed(() => telefon.value && ['user', 'guru'].includes(user.value.role))
const { gelap, tukar } = useTema()
const { status: notifikasi, ralat: ralatNotifikasi, hidupkan, matikan } = useNotifikasi()
const { jemputan, pasang } = usePasang()
const caraIphone = ref(null)

const helaianAkaun = ref(null)
const helaianPassword = ref(null)
const disimpan = ref('')

const maklumat = useForm({ name: user.value.name, ic: user.value.ic ?? '', email: user.value.email })
const kataLaluan = useForm({ current_password: '', password: '', password_confirmation: '' })

// Dari kad "Isi No. IC anda" di Home
onMounted(() => {
    if (new URLSearchParams(window.location.search).get('isi') === 'ic') helaianAkaun.value.buka()
})

const simpanMaklumat = () => maklumat.patch('/profile', {
    preserveScroll: true,
    onSuccess: () => {
        helaianAkaun.value.tutup()
        disimpan.value = 'Maklumat akaun disimpan'
    },
})
const simpanPassword = () => kataLaluan.put('/password', {
    errorBag: 'updatePassword',
    preserveScroll: true,
    onSuccess: () => {
        kataLaluan.reset()
        helaianPassword.value.tutup()
        disimpan.value = 'Password sudah ditukar'
    },
})

const MEDAN_AKAUN = [
    { kunci: 'name', label: 'Nama', jenis: 'text', auto: 'name' },
    { kunci: 'ic', label: 'No. IC (untuk log masuk)', jenis: 'text', papan: 'numeric', had: 14, pilihan: true },
    { kunci: 'email', label: 'Emel (untuk resit dan peringatan)', jenis: 'email', auto: 'email' },
]
const MEDAN_PASSWORD = [
    { kunci: 'current_password', label: 'Password sekarang', jenis: 'password', auto: 'current-password' },
    { kunci: 'password', label: 'Password baru', jenis: 'password', auto: 'new-password' },
    { kunci: 'password_confirmation', label: 'Taip semula password baru', jenis: 'password', auto: 'new-password' },
]
const WARNA_ANAK = ['bg-[#FFD02E] text-[#3A2600]', 'bg-[#5AB2FF] text-[#06294A]', 'bg-[#3DD598] text-[#06341B]', 'bg-[#FF8FC7] text-[#4D0A2B]']
</script>

<template>
    <Head title="Profil" />

    <AppLayout title="Profil" :penuh="penuh" :tanpa-alert="penuh">
        <div class="text-[#2A2440] dark:text-[#EEEBFA]" :class="penuh ? 'min-h-full bg-[#F3EDFD] pb-32 dark:bg-[#0F0E17]' : 'mx-auto max-w-4xl pb-6'">
            <!-- Kad nama: tag nama pelajar, lubang tali di atas -->
            <header class="kepala relative px-5 text-center text-white" :class="penuh ? 'kepala-penuh pb-16 pt-[max(env(safe-area-inset-top),20px)]' : 'kepala-kad pb-7 pt-5'">
                <span class="lubang mx-auto block h-2.5 w-14 rounded-full" aria-hidden="true"></span>
                <span class="mx-auto mt-5 grid size-[88px] place-items-center rounded-full bg-[#FFD02E] text-[40px] font-bold text-[#3B0F80]" aria-hidden="true">{{ inisial }}</span>
                <h1 class="mt-3 break-words text-2xl font-bold leading-tight tracking-tight">{{ user.name }}</h1>
                <p class="mt-1 break-all text-[15px] text-white/90">{{ user.email }}</p>
                <p class="mt-3 inline-block rounded-full bg-white px-4 py-1 text-sm font-semibold text-purple-900">{{ LABEL_ROLE[user.role] }}</p>
            </header>

            <div class="grid items-start gap-4 md:grid-cols-2" :class="penuh ? 'relative -mt-9 px-4' : 'mt-5'">
                <p v-if="disimpan" role="status" class="flex items-center gap-2 rounded-3xl bg-[#DDF6E8] px-5 py-3.5 font-medium text-[#14633A] md:col-span-2"><Ikon :ikon="ikonTanda" :tebal="2.5" class="text-xl" />{{ disimpan }}</p>

                <section class="kad-kilat overflow-hidden py-2" :class="!anak.length && 'md:col-span-2'" aria-label="Akaun">
                    <BarisProfil label="Nama, No. IC dan emel" :ikon="ikonProfil" @tekan="helaianAkaun.buka()" />
                    <BarisProfil label="Tukar password" @tekan="helaianPassword.buka()" />
                    <BarisProfil label="Mod gelap" :ikon="ikonBulan" :suis="gelap" @tekan="tukar" />
                    <BarisProfil v-if="['mati', 'hidup'].includes(notifikasi)" label="Notification" :ikon="ikonLoceng" :suis="notifikasi === 'hidup'" @tekan="notifikasi === 'hidup' ? matikan() : hidupkan()" />
                    <p v-if="notifikasi === 'disekat'" class="px-5 py-3 text-sm">Notification disekat. Buka setting telefon atau browser dan benarkan notification untuk laman ini.</p>
                    <p v-if="ralatNotifikasi" role="alert" class="px-5 py-3 text-sm text-[#B3243F] dark:text-rose-300">{{ ralatNotifikasi }}</p>
                    <BarisProfil v-if="notifikasi === 'pasang'" label="Pasang app dan notification" :ikon="ikonRumah" @tekan="caraIphone.buka()" />
                    <BarisProfil v-else-if="jemputan" label="Pasang app" :ikon="ikonRumah" @tekan="pasang" />
                </section>

                <section v-if="anak.length" class="kad-kilat p-5">
                    <h2 class="text-lg font-semibold">Anak saya</h2>
                    <ul class="mt-3 space-y-3">
                        <li v-for="(a, i) in anak" :key="a.daftar_id" class="flex items-center gap-3">
                            <span class="grid size-11 shrink-0 place-items-center rounded-full text-lg font-bold" :class="WARNA_ANAK[i % WARNA_ANAK.length]">{{ i + 1 }}</span>
                            <p class="min-w-0"><span class="block break-words font-medium leading-snug">{{ a.nama }}</span><span class="text-sm text-[#5F5A75] dark:text-[#B4AFCA]">{{ a.kelas }}</span></p>
                        </li>
                    </ul>
                    <a href="/daftar" class="mt-4 flex h-12 items-center justify-center gap-2 rounded-full bg-[#EFE8FC] font-semibold text-purple-900 active:scale-[.98] dark:bg-white/10 dark:text-purple-200"><Ikon :ikon="ikonTambahOrang" class="text-xl" />Daftar anak lain</a>
                </section>

                <button type="button" class="kad-kilat flex h-14 items-center justify-center gap-2 font-semibold text-[#C4183C] active:scale-[.98] dark:text-rose-300 md:col-span-2" @click="router.post('/logout')"><Ikon :ikon="ikonKeluar" class="text-xl" />Log keluar</button>
            </div>
        </div>

        <CaraPasangIphone ref="caraIphone" />
        <Helaian ref="helaianAkaun" tajuk="Nama, No. IC dan emel">
            <BorangProfil :form="maklumat" :medan="MEDAN_AKAUN" butang="Simpan" @hantar="simpanMaklumat" />
        </Helaian>
        <Helaian ref="helaianPassword" tajuk="Tukar password">
            <BorangProfil :form="kataLaluan" :medan="MEDAN_PASSWORD" butang="Tukar password" @hantar="simpanPassword" />
        </Helaian>
    </AppLayout>
</template>

<style scoped>
.kepala { background: radial-gradient(80% 90% at 85% 0, #8B4DE0, transparent 65%), linear-gradient(170deg, #5B1FA8, #3B0F80); }
.kepala-penuh { border-radius: 0 0 40px 40px; }
.kepala-kad { border-radius: 32px; }
.lubang { background: rgba(20, 0, 60, .45); box-shadow: inset 0 2px 3px rgba(0, 0, 0, .4), 0 1px 0 rgba(255, 255, 255, .25); }
</style>
