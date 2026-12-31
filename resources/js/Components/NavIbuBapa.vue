<script setup>
/**
 * Nav bawah ibu bapa (telefon sahaja): Home, Jadual, QR, Prestasi, Profil.
 * QR membuka helaian dengan kod QR anak, tanpa bertukar halaman.
 * Helaian juga boleh dibuka dari tempat lain: window.dispatchEvent(new Event('buka-qr'))
 */
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { ikonCarta, ikonKalendar, ikonProfil, ikonQr, ikonRumah } from '../ikon/biskit.js'
import KodQr from './KodQr.vue'
import NavBawah from './NavBawah.vue'
import PilihAnak from './PilihAnak.vue'
import { useAnakDipilih } from '../composables/useAnakDipilih.js'

defineProps({ papar: { type: Boolean, default: true } }) // false = helaian QR sahaja

const page = usePage()
const anak = computed(() => page.props.anakSaya ?? [])
const { dipilih: pilihan, semasa } = useAnakDipilih(() => anak.value)

const helaian = ref(null)
const buka = () => helaian.value.showModal()
const tekanLuar = (e) => {
    if (e.target === helaian.value) helaian.value.close()
}

const PAUTAN = [
    { label: 'Home', href: '/dashboard', ikon: ikonRumah, dalam: ['/user/bayaran', '/user/peperiksaan', '/user/sejarah'] },
    { label: 'Jadual', href: '/user/jadual', ikon: ikonKalendar },
    { label: 'QR', ikon: ikonQr, tekan: buka, tengah: true },
    { label: 'Prestasi', href: '/user/prestasi', ikon: ikonCarta },
    { label: 'Profil', href: '/profile', ikon: ikonProfil },
]

onMounted(() => window.addEventListener('buka-qr', buka))
onBeforeUnmount(() => window.removeEventListener('buka-qr', buka))
</script>

<template>
    <div>
        <NavBawah v-if="papar" :pautan="PAUTAN" />

        <Teleport to="body">
            <dialog ref="helaian" class="helaian-qr" aria-labelledby="tajuk-qr" @click="tekanLuar">
                <div class="p-6 text-center">
                    <template v-if="semasa">
                        <PilihAnak v-model="pilihan" :anak="anak" class="mb-4" />
                        <h2 id="tajuk-qr" class="break-words text-xl font-semibold">{{ semasa.nama }}</h2>
                        <p class="text-[#6B6680] dark:text-[#A9A4C0]">{{ semasa.kelas }}</p>
                        <KodQr :pelajar-id="semasa.pelajar_id" :nama="semasa.nama" class="mx-auto mt-4 max-w-[280px]" />
                        <p class="mt-4 text-sm text-[#6B6680] dark:text-[#A9A4C0]">Tunjuk kod ini kepada cikgu untuk rekod kehadiran.</p>
                    </template>
                    <h2 v-else id="tajuk-qr" class="py-8 font-semibold">Kod QR muncul selepas pendaftaran selesai.</h2>
                    <button type="button" class="mt-5 h-12 w-full rounded-full bg-[#F3EFFA] font-semibold active:scale-[.98] dark:bg-white/10" @click="helaian.close()">Tutup</button>
                </div>
            </dialog>
        </Teleport>
    </div>
</template>

<style>
.helaian-qr {
    width: min(100% - 24px, 400px);
    max-height: calc(100dvh - 24px);
    margin: auto;
    padding: 0;
    overflow-y: auto;
    border: 0;
    border-radius: 32px;
    background: #fff;
    color: #29233F;
}
.helaian-qr[open] { animation: helaian-naik .35s cubic-bezier(.2, .9, .3, 1); }
.helaian-qr::backdrop { background: rgba(28, 20, 60, .55); }
.dark .helaian-qr { background: #1A1826; color: #EEEBFA; }
@keyframes helaian-naik { from { opacity: 0; transform: translateY(40px); } }
@media (max-width: 767px) { .helaian-qr { margin-bottom: 12px; } }
@supports (corner-shape: squircle) { .helaian-qr { border-radius: 56px; corner-shape: squircle; } }
@media (prefers-reduced-motion: reduce) { .helaian-qr[open] { animation: none; } }
</style>
