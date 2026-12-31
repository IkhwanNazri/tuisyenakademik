import { nextTick, ref } from 'vue'

// Dikongsi semua komponen (di luar function). Nilai awal ikut class yang
// diletak oleh skrip kecil dalam app.blade.php (elak kelip putih).
const gelap = ref(typeof document !== 'undefined' && document.documentElement.classList.contains('dark'))

const ID_GAYA = 'animasi-tema-vt'
let sedangTukar = false

const pasangTema = () => {
    gelap.value = !gelap.value
    document.documentElement.classList.toggle('dark', gelap.value)
    try { localStorage.setItem('tema', gelap.value ? 'gelap' : 'cerah') } catch { /* abaikan */ }
}

// Bulatan terbit dari butang (View Transition). Koordinat dalam peratus supaya tepat pada skala paparan pecahan.
const laluanKlip = (x, y, lebar, tinggi) => {
    const jejari = Math.hypot(Math.max(x, lebar - x), Math.max(y, tinggi - y))
    const peratusJejari = (jejari / (Math.hypot(lebar, tinggi) / Math.SQRT2)) * 100
    const pusat = `${(x / lebar) * 100}% ${(y / tinggi) * 100}%`
    return [`circle(0% at ${pusat})`, `circle(${peratusJejari}% at ${pusat})`]
}

export function useTema() {
    // Beri elemen butang (atau event klik) supaya animasi terbit dari situ.
    const tukar = (sumber) => {
        const butang = sumber?.currentTarget ?? sumber
        const boleh = butang?.getBoundingClientRect
            && typeof document.startViewTransition === 'function'
            && !window.matchMedia('(prefers-reduced-motion: reduce)').matches

        if (!boleh) return pasangTema()
        if (sedangTukar) return
        sedangTukar = true

        const { top, left, width, height } = butang.getBoundingClientRect()
        const klip = laluanKlip(left + width / 2, top + height / 2, window.innerWidth, window.innerHeight)

        const gaya = document.createElement('style')
        gaya.id = ID_GAYA
        gaya.textContent = `::view-transition-old(root),::view-transition-new(root){animation:none;mix-blend-mode:normal}::view-transition-new(root){clip-path:${klip[0]}}`
        document.head.appendChild(gaya)

        const peralihan = document.startViewTransition(async () => {
            pasangTema()
            await nextTick()
        })
        peralihan.ready
            .then(() => document.documentElement.animate(
                { clipPath: klip },
                { duration: 450, easing: 'ease-in-out', fill: 'forwards', pseudoElement: '::view-transition-new(root)' },
            ))
            .catch(() => {})
        peralihan.finished.catch(() => {}).finally(() => { sedangTukar = false; gaya.remove() })
    }

    return { gelap, tukar }
}
