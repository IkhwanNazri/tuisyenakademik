// Menutup splash dan memaparkan tanda memuat. Rupa: resources/views/components/skrin-mula.blade.php
import { router } from '@inertiajs/vue3'

const MASA_SPLASH = 1400 // cukup untuk logo siap dilukis
const LAMBAT = 350       // halaman lebih pantas daripada ini tidak perlu tanda memuat

export const tutupSplash = () => {
    const akar = document.documentElement
    const splash = document.getElementById('splash')
    if (!splash) return

    const tunggu = akar.classList.contains('splash-cepat') ? 0 : Math.max(0, MASA_SPLASH - performance.now())
    setTimeout(() => {
        splash.classList.add('tutup')
        akar.classList.remove('splash-buka')
        setTimeout(() => splash.remove(), 500)
    }, tunggu)
}

export const pasangTandaMemuat = () => {
    const tanda = document.getElementById('memuat')
    if (!tanda) return
    let pemasa

    const papar = (ya) => {
        clearTimeout(pemasa)
        tanda.classList.toggle('papar', ya)
        tanda.setAttribute('aria-label', ya ? 'Memuatkan' : '')
    }

    router.on('start', ({ detail: { visit } }) => {
        // Hanya pertukaran halaman. Borang ada tanda sendiri, dan muat semula data berlaku di belakang
        if (visit.method !== 'get' || visit.only?.length || visit.prefetch || visit.preserveState === true) return
        clearTimeout(pemasa)
        pemasa = setTimeout(() => papar(true), LAMBAT)
    })
    router.on('finish', ({ detail: { visit } }) => { if (!visit.prefetch) papar(false) })
}
