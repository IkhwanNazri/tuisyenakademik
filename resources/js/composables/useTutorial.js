import { onBeforeUnmount, onMounted } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { driver } from 'driver.js'
import 'driver.js/dist/driver.css'

// Tutorial spotlight Home ibu bapa di telefon. Sekali sahaja bagi setiap akaun pada telefon itu.
// Boleh diulang dari Lain-lain: window.dispatchEvent(new Event('mula-tutorial'))
const LANGKAH = [
    [null, 'Selamat datang', 'Jom tengok sekejap cara guna app ini.'],
    ['notifikasi', 'Hidupkan notification dahulu', 'Tekan butang ini supaya peringatan kelas dan yuran masuk ke telefon. iPhone: letak app di Home Screen dahulu.', true],
    ['peringatan', 'Simpan dalam kalendar', 'Tekan Peringatan supaya kalendar telefon ingatkan anda sebelum kelas.', true],
    ['hero', 'Kelas anak anda', 'Hari dan waktu kelas seterusnya ada di sini.'],
    ['Bayar', 'Bayaran', 'Tekan sini untuk bayar modul, yuran bulanan dan lain-lain.'],
    ['Kehadiran', 'Kehadiran', 'Semak sama ada anak hadir ke kelas.'],
    ['Notis', 'Notis', 'Peringatan kelas daripada pusat masuk di sini.'],
    ['nav-QR', 'Kod QR anak', 'Tunjuk kod ini kepada cikgu setiap kali datang kelas.'],
    ['nav-Jadual', 'Jadual', 'Semua hari kelas anak.'],
    ['nav-Prestasi', 'Prestasi', 'Markah ujian anak.'],
    ['nav-Profil', 'Profil', 'Kemas kini maklumat dan password anda.'],
]

export const useTutorial = (telefon) => {
    const kunci = `tutorial-selesai-2-${usePage().props.auth.user.id}`
    let pandu = null
    let tangguh = null

    const mula = () => {
        if (!telefon.value) return
        const steps = LANGKAH
            // bolehTekan: ibu bapa tekan butang sebenar dalam sorotan, kemudian ke langkah seterusnya
            .map(([sasaran, title, description, bolehTekan]) => ({ element: sasaran && document.querySelector(`[data-tour="${sasaran}"]`), sasaran, bolehTekan, popover: { title, description } }))
            .filter((l) => !l.sasaran || l.element) // butang yang tiada (contoh: belum ada anak) dilangkau
            .map(({ element, popover, bolehTekan }) => {
                if (!element) return { popover }
                if (!bolehTekan) return { element, popover }

                const ditekan = (e) => { if (e.target.closest('button')) setTimeout(() => pandu?.moveNext(), 300) }

                return {
                    element,
                    popover,
                    disableActiveInteraction: false,
                    onHighlighted: () => element.addEventListener('click', ditekan),
                    onDeselected: () => element.removeEventListener('click', ditekan),
                }
            })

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
