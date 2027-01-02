import { onBeforeUnmount, onMounted } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { driver } from 'driver.js'
import 'driver.js/dist/driver.css'

// Tutorial spotlight Home ibu bapa di telefon. Sekali sahaja bagi setiap akaun pada telefon itu.
// Boleh diulang dari Lain-lain: window.dispatchEvent(new Event('mula-tutorial'))
const LANGKAH = [
    [null, 'Selamat datang', 'Jom tengok sekejap cara guna app ini.'],
    ['hero', 'Kelas anak anda', 'Hari dan waktu kelas seterusnya ada di sini.'],
    ['Bayar', 'Bayar yuran', 'Tekan sini untuk bayar yuran bulanan.'],
    ['Kehadiran', 'Kehadiran', 'Semak sama ada anak hadir ke kelas.'],
    ['Notis', 'Notis', 'Peringatan kelas daripada pusat masuk di sini.'],
    ['nav-QR', 'Kod QR anak', 'Tunjuk kod ini kepada cikgu setiap kali datang kelas.'],
    ['nav-Jadual', 'Jadual', 'Semua hari kelas anak.'],
    ['nav-Prestasi', 'Prestasi', 'Markah ujian anak.'],
    ['nav-Profil', 'Profil', 'Kemas kini maklumat dan password anda.'],
]

export const useTutorial = (telefon) => {
    const kunci = `tutorial-selesai-${usePage().props.auth.user.id}`
    let pandu = null
    let tangguh = null

    const mula = () => {
        if (!telefon.value) return
        const steps = LANGKAH
            .map(([sasaran, title, description]) => ({ element: sasaran && document.querySelector(`[data-tour="${sasaran}"]`), sasaran, popover: { title, description } }))
            .filter((l) => !l.sasaran || l.element) // butang yang tiada (contoh: belum ada anak) dilangkau
            .map(({ element, popover }) => (element ? { element, popover } : { popover }))

        pandu = driver({
            steps,
            showProgress: true,
            progressText: '{{current}} / {{total}}',
            nextBtnText: 'Seterusnya',
            prevBtnText: 'Kembali',
            doneBtnText: 'Faham',
            stagePadding: 6,
            stageRadius: 18,
            popoverClass: 'tutorial-pop',
            animate: !window.matchMedia('(prefers-reduced-motion: reduce)').matches,
            disableActiveInteraction: true,
            onDestroyStarted: () => {
                localStorage.setItem(kunci, '1')
                pandu.destroy()
            },
        })
        pandu.drive()
    }

    // Popup yuran atau helaian lain sedang terbuka: tunggu ditutup dahulu
    const bilaSedia = () => {
        const terbuka = document.querySelector('dialog[open]')
        if (terbuka) return terbuka.addEventListener('close', () => { tangguh = setTimeout(bilaSedia, 300) }, { once: true })
        mula()
    }
    const ulang = () => { tangguh = setTimeout(bilaSedia, 300) }

    onMounted(() => {
        window.addEventListener('mula-tutorial', ulang)
        if (telefon.value && !localStorage.getItem(kunci)) tangguh = setTimeout(bilaSedia, 700)
    })
    onBeforeUnmount(() => {
        window.removeEventListener('mula-tutorial', ulang)
        clearTimeout(tangguh)
        pandu?.destroy() // tukar halaman: tidak dikira selesai
    })
}
