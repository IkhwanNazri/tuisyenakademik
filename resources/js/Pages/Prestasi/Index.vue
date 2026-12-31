<script setup>
/**
 * Prestasi anak: tahap, kedudukan, streak, lencana dan kemajuan subjek.
 * Data: DashboardController@prestasi -> App\Services\Prestasi
 */
import { computed } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import {
    ikonBuku, ikonKira, ikonKalendar, ikonCarta, ikonJam, ikonApi, ikonSains, ikonHuruf, ikonKad, ikonTugu, ikonPiala,
} from '../../ikon/biskit.js'
import Ikon from '../../Components/Ikon.vue'
import AppLayout from '../../Layouts/AppLayout.vue'
import IkonHias from '../../Components/IkonHias.vue'
import PilihAnak from '../../Components/PilihAnak.vue'
import Lencana from './Lencana.vue'
import PrestasiTelefon from './PrestasiTelefon.vue'
import { useAnakDipilih } from '../../composables/useAnakDipilih.js'
import { useIsMobile } from '../../composables/useIsMobile.js'

const props = defineProps({ anak: { type: Array, required: true } })

const telefon = useIsMobile()
const { dipilih, semasa } = useAnakDipilih(() => props.anak)
const p = computed(() => semasa.value?.prestasi)

const IKON_SUBJEK = { Matematik: ikonKira, Sains: ikonSains, 'Bahasa Melayu': ikonBuku, 'Bahasa Inggeris': ikonHuruf, Sejarah: ikonTugu }

// 18.5 -> "18j 30m"
const jam = computed(() => {
    const minit = Math.round(p.value.jamBelajar * 60)
    return `${Math.floor(minit / 60)}j ${minit % 60}m`
})
</script>

<template>
    <Head title="Prestasi" />

    <AppLayout title="Prestasi" :penuh="telefon" :tanpa-alert="telefon">
        <PrestasiTelefon v-if="semasa && telefon" v-model="dipilih" :anak="anak" :semasa="semasa" :jam="jam" />
        <div v-else-if="semasa" class="mx-auto max-w-5xl text-[#2A2440] dark:text-[#EEEBFA]">
            <!-- Kepala pelajar -->
            <header class="kepala px-5 pb-20 pt-[max(env(safe-area-inset-top),20px)] text-white md:px-8 md:pt-8">
                <PilihAnak v-model="dipilih" :anak="anak" atas-ungu class="mb-5" />
                <div class="flex items-center gap-4">
                    <span class="grid size-20 shrink-0 place-items-center rounded-full bg-white text-3xl font-bold text-purple-900 ring-4 ring-white/30 md:size-24" aria-hidden="true">{{ semasa.nama.charAt(0) }}</span>
                    <div class="min-w-0">
                        <h1 class="break-words text-2xl font-bold leading-tight tracking-tight">{{ semasa.nama }}</h1>
                        <p class="text-white/90">{{ semasa.kelas }}</p>
                        <p class="mt-1 flex items-center gap-2 text-sm"><Ikon :ikon="ikonKad" />ID pelajar AT{{ String(semasa.pelajar_id).padStart(5, '0') }}</p>
                    </div>
                </div>
            </header>

            <div class="relative z-10 -mt-14 space-y-4 px-4 pb-32 md:px-8 md:pb-0">
                <dl class="kad-kaca !bg-white grid grid-cols-2 divide-x divide-[#E6DDF7] py-4 dark:!bg-[#1A1826] dark:divide-white/10">
                    <div class="flex items-center gap-3 px-4"><Ikon :ikon="ikonCarta" class="text-2xl text-purple-700 dark:text-purple-300" /><div><dt class="text-sm">Tahap akademik</dt><dd class="text-lg font-bold leading-tight text-purple-800 dark:text-purple-300">{{ p.tahap ?? 'Belum ada' }}</dd></div></div>
                    <div class="flex items-center gap-3 px-4"><Ikon :ikon="ikonPiala" class="text-2xl text-purple-700 dark:text-purple-300" /><div><dt class="text-sm">Kedudukan kelas</dt><dd class="text-lg font-bold leading-tight text-purple-800 dark:text-purple-300"><template v-if="p.kedudukan">#{{ p.kedudukan.nombor }} <span class="text-base font-medium text-[#6B6680] dark:text-[#A9A4C0]">/ {{ p.kedudukan.daripada }}</span></template><template v-else>Belum ada</template></dd></div></div>
                </dl>

                <dl class="grid grid-cols-2 gap-3">
                    <div class="petak petak-ungu flex items-center gap-3 p-4 text-white"><Ikon :ikon="ikonApi" class="text-3xl text-[#FFB020]" /><div><dt class="text-sm leading-tight">Hadir berturut-turut</dt><dd class="text-xl font-bold">{{ p.streak }} kelas</dd></div></div>
                    <div class="petak flex items-center gap-3 bg-white p-4 dark:bg-[#1A1826]"><Ikon :ikon="ikonJam" class="text-3xl text-purple-700 dark:text-purple-300" /><div><dt class="text-sm leading-tight">Jumlah masa belajar</dt><dd class="text-xl font-bold">{{ jam }}</dd></div></div>
                </dl>

                <div class="grid items-start gap-4 lg:grid-cols-2">
                    <section class="kad-kaca p-5">
                        <h2 class="mb-4 text-lg font-semibold">Lencana pencapaian</h2>
                        <div class="grid grid-cols-2 gap-x-2 gap-y-5 min-[420px]:grid-cols-4"><Lencana v-for="l in p.lencana" :key="l.kunci" :lencana="l" /></div>
                    </section>

                    <section class="kad-kaca p-5">
                        <h2 class="mb-4 text-lg font-semibold">Kemajuan subjek</h2>
                        <p v-if="!p.subjek.length" class="text-sm text-[#6B6680] dark:text-[#A9A4C0]">Markah akan keluar di sini selepas ujian pertama.</p>
                        <ul v-else :key="dipilih" class="space-y-4">
                            <li v-for="(s, i) in p.subjek" :key="s.subjek" class="flex items-center gap-3">
                                <IkonHias :ikon="IKON_SUBJEK[s.subjek] ?? ikonBuku" tema="ungu" :saiz="36" />
                                <div class="min-w-0 flex-1">
                                    <p class="flex items-baseline justify-between gap-2"><span class="font-medium">{{ s.subjek }}</span><span class="font-semibold tabular-nums">{{ s.markah }}%</span></p>
                                    <div class="mt-1.5 h-2.5 overflow-hidden rounded-full bg-[#E3DCF3] dark:bg-white/10"><div class="bar h-full rounded-full" :style="{ width: `${s.markah}%`, '--i': i }"></div></div>
                                    <p class="mt-1 text-xs text-[#6B6680] dark:text-[#A9A4C0]">{{ s.ujian }}</p>
                                </div>
                            </li>
                        </ul>
                    </section>
                </div>

                <Link href="/user/jadual" class="petak petak-ungu flex items-center gap-4 p-5 text-white active:scale-[.98]">
                    <IkonHias :ikon="ikonKalendar" tema="kuning" :saiz="52" />
                    <span><span class="block text-lg font-bold">Jadual kelas mingguan</span><span class="text-sm text-white/90">Lihat hari dan masa kelas</span></span>
                </Link>
            </div>
        </div>
        <p v-else class="kad-kaca m-4 p-6 text-center">Prestasi keluar selepas pendaftaran selesai.</p>
    </AppLayout>
</template>

<style scoped>
.kepala { background: radial-gradient(90% 120% at 100% 0%, #8B45DC, transparent 65%), linear-gradient(150deg, #5B1FA8, #3B0F80); }
.petak { border-radius: 26px; transition: transform .15s ease-out; box-shadow: 0 14px 30px -24px rgba(60, 35, 130, .6); }
.petak-ungu { background: linear-gradient(120deg, #4C1597, #7C35D9); }
.bar { background: linear-gradient(90deg, #8B5CF6, #5B21B6); transform-origin: left; animation: tumbuh .8s cubic-bezier(.2, .9, .3, 1) calc(var(--i) * 80ms) backwards; }
@keyframes tumbuh { from { transform: scaleX(0); } }
@media (min-width: 768px) { .kepala { border-radius: 36px; } }
@supports (corner-shape: squircle) {
    .petak { border-radius: 46px; corner-shape: squircle; }
    @media (min-width: 768px) { .kepala { border-radius: 64px; corner-shape: squircle; } }
}
@media (prefers-reduced-motion: reduce) { .bar { animation: none; } }
</style>
