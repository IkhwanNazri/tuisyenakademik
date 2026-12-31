<script setup>
import { onBeforeUnmount, ref } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '../../Layouts/AppLayout.vue'

// Imbas QR pelajar dengan kamera -> rekod kehadiran (Admin\KehadiranController@rekodImbasan)
const props = defineProps({ guru: { type: Boolean, default: false } })

const urlImbas = props.guru ? '/guru/imbas-qr' : '/panel/imbas-qr'
const urlSenarai = props.guru ? '/guru/pelajar' : '/panel/kehadiran'
const kadClass = 'rounded-2xl bg-white ring-1 ring-[#EEEAF6] dark:bg-[#1A1826] dark:ring-white/[.06]'

const kameraHidup = ref(false)
const memproses = ref(false)
const ralat = ref('')
const hasil = ref(null) // { nama, kelas, masa, sudahAda }

let pengimbas = null

const mula = async () => {
    ralat.value = ''
    hasil.value = null
    memproses.value = true

    try {
        // Pustaka kamera dimuat hanya bila perlu
        const { Html5Qrcode } = await import('html5-qrcode')
        pengimbas ??= new Html5Qrcode('kamera')
        await pengimbas.start({ facingMode: 'environment' }, { fps: 10, qrbox: 220 }, bilaJumpa)
        kameraHidup.value = true
    } catch {
        ralat.value = 'Kamera tidak dapat dibuka. Benarkan akses kamera dan guna HTTPS atau localhost.'
    } finally {
        memproses.value = false
    }
}

const berhenti = async () => {
    if (!kameraHidup.value) return
    kameraHidup.value = false
    await pengimbas.stop()
}

const bilaJumpa = async (idPelajar) => {
    if (memproses.value) return // elak hantar dua kali untuk QR sama
    memproses.value = true

    try {
        await berhenti()
        const { data } = await window.axios.post(urlImbas, { id: idPelajar })
        hasil.value = data
    } catch (e) {
        ralat.value = e.response?.data?.error ?? 'Gagal menghubungi server. Cuba lagi.'
    } finally {
        memproses.value = false
    }
}

onBeforeUnmount(berhenti)
</script>

<template>
    <Head title="Imbas QR" />

    <AppLayout title="Imbas QR">
        <section :class="kadClass" class="mx-auto max-w-lg p-6 text-[#29233F] dark:text-[#EEEBFA]">
            <h3 class="text-[16px] font-semibold">Rekod kehadiran</h3>
            <p class="mb-5 mt-1 text-[13px] text-[#6B6680] dark:text-[#8F8AA8]">Halakan kamera pada kod QR pelajar.</p>

            <!-- Kamera dipasang di sini oleh html5-qrcode -->
            <div id="kamera" class="min-h-[240px] overflow-hidden rounded-2xl bg-[#F3EFFA] dark:bg-white/5"></div>

            <div v-if="hasil" role="status" class="mt-4 rounded-2xl p-4" :class="hasil.sudahAda ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800'">
                <p class="font-semibold">{{ hasil.nama }}</p>
                <p class="text-sm">{{ hasil.kelas }}</p>
                <p class="mt-1 text-sm">{{ hasil.sudahAda ? 'Sudah direkod hari ini pada' : 'Hadir pada' }} {{ hasil.masa }}</p>
            </div>
            <p v-if="ralat" role="alert" class="mt-4 rounded-2xl bg-red-50 p-4 text-sm text-red-700">{{ ralat }}</p>

            <button
                type="button" :disabled="memproses"
                class="mt-5 h-11 w-full rounded-full bg-purple-900 text-sm font-medium text-white transition hover:bg-purple-800 disabled:opacity-50"
                @click="kameraHidup ? berhenti() : mula()"
            >
                {{ kameraHidup ? 'Berhenti' : (hasil || ralat ? 'Imbas lagi' : 'Mula imbas') }}
            </button>

            <Link :href="urlSenarai" class="mt-3 block text-center text-sm font-semibold text-purple-700 dark:text-purple-300">Lihat senarai kehadiran</Link>
        </section>
    </AppLayout>
</template>
