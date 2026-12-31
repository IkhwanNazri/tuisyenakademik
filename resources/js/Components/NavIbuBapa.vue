<script setup>
/**
 * Nav bawah ibu bapa (telefon sahaja): Home, Jadual, QR, Prestasi, Profil.
 * QR membuka helaian dengan kod QR anak, tanpa bertukar halaman.
 * Helaian juga boleh dibuka dari tempat lain: window.dispatchEvent(new Event('buka-qr'))
 */
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { faCalendarDays, faChartSimple, faCircleUser, faHouse, faQrcode } from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import KodQr from './KodQr.vue'
import PilihAnak from './PilihAnak.vue'

defineProps({ papar: { type: Boolean, default: true } }) // false = helaian QR sahaja

const page = usePage()
const anak = computed(() => page.props.anakSaya ?? [])
const pilihan = ref(null)
const semasa = computed(() => anak.value.find((a) => a.daftar_id === pilihan.value) ?? anak.value[0])

const PAUTAN = [
    { label: 'Home', href: '/dashboard', ikon: faHouse },
    { label: 'Jadual', href: '/user/jadual', ikon: faCalendarDays },
    { label: 'QR', ikon: faQrcode },
    { label: 'Prestasi', href: '/user/prestasi', ikon: faChartSimple },
    { label: 'Profil', href: '/profile', ikon: faCircleUser },
]
const aktif = (href) => page.url.split('?')[0] === href

const helaian = ref(null)
const buka = () => {
    pilihan.value = semasa.value?.daftar_id ?? null
    helaian.value.showModal()
}
const tekanLuar = (e) => {
    if (e.target === helaian.value) helaian.value.close()
}
onMounted(() => window.addEventListener('buka-qr', buka))
onBeforeUnmount(() => window.removeEventListener('buka-qr', buka))
</script>

<template>
    <div>
        <nav v-if="papar" aria-label="Menu bawah" class="fixed inset-x-0 bottom-0 z-40 px-4 pb-[max(env(safe-area-inset-bottom),12px)] md:hidden">
            <div class="bar mx-auto grid max-w-md grid-cols-5 p-2">
                <component
                    :is="p.href ? Link : 'button'" v-for="p in PAUTAN" :key="p.label"
                    :href="p.href" :type="p.href ? undefined : 'button'" :aria-current="p.href && aktif(p.href) ? 'page' : undefined"
                    class="butang flex h-14 flex-col items-center justify-center gap-1 text-xs font-semibold"
                    :class="p.href ? (aktif(p.href) ? 'text-purple-800 dark:text-violet-300' : 'text-[#4A4566] dark:text-[#C9C4DE]') : 'butang-qr text-white'"
                    v-on="p.href ? {} : { click: buka }"
                >
                    <FontAwesomeIcon :icon="p.ikon" class="text-[20px]" aria-hidden="true" />
                    {{ p.label }}
                </component>
            </div>
        </nav>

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

<style scoped>
.bar {
    border-radius: 28px;
    background: rgba(255, 255, 255, .88);
    backdrop-filter: blur(20px) saturate(180%);
    box-shadow: inset 0 1px 0 #fff, 0 16px 36px -14px rgba(60, 35, 130, .45);
}
.dark .bar { background: rgba(35, 32, 51, .92); box-shadow: inset 0 1px 0 rgba(255, 255, 255, .08); }
.butang { border-radius: 20px; transition: transform .12s ease, background-color .2s ease; }
.butang:active { transform: scale(.94); }
/* QR di tengah: terangkat, paling mudah dicapai */
.butang-qr { margin-top: -22px; height: 74px; background: linear-gradient(160deg, #8B4FE0, #4C1597); box-shadow: inset 0 1px 0 rgba(255, 255, 255, .4), 0 16px 26px -12px rgba(76, 21, 151, .9); }
.butang:focus-visible { outline: 3px solid #A78BFA; outline-offset: -2px; }
@supports (corner-shape: squircle) {
    .bar { border-radius: 50px; corner-shape: squircle; }
    .butang { border-radius: 36px; corner-shape: squircle; }
}
@media (prefers-reduced-transparency: reduce) { .bar { background: #fff; backdrop-filter: none; } }
</style>
