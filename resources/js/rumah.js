// Interaksi homepage. Tanpa rangka kerja supaya laju dibuka di telefon.
import { renderSVG } from 'uqr'

const cari = (pemilih) => document.querySelector(pemilih)
const kurangGerak = matchMedia('(prefers-reduced-motion: reduce)')

/** QR pada kad contoh betul-betul boleh diimbas: buka borang pendaftaran. */
const lukisQr = () => {
    cari('[data-qr]').innerHTML = renderSVG(`${location.origin}/daftar`, { border: 0, blackColor: '#23256B' })
}

/** Sinar lalu atas kad, kemudian dua notis sampai. Main sekali semasa dibuka, dan setiap kali kad ditekan. */
const sediakanImbasan = () => {
    const pentas = cari('[data-pentas]')
    const main = () => {
        pentas.classList.remove('imbas')
        void pentas.offsetWidth // paksa animasi bermula semula
        pentas.classList.add('imbas')
    }

    cari('[data-imbas]').addEventListener('click', main)
    main()
}

/** Kad condong ikut tetikus dengan spring, jadi gerakan boleh diubah bila-bila masa. */
const sediakanCondong = () => {
    if (!matchMedia('(hover: hover)').matches || kurangGerak.matches) return

    const pentas = cari('[data-pentas]')
    const kad = cari('[data-condong]')
    const KEKUATAN = 0.09
    const REDAMAN = 0.74
    const paksi = { x: { kini: 0, laju: 0, sasaran: 0 }, y: { kini: 0, laju: 0, sasaran: 0 } }
    let bingkai = 0

    const gerak = () => {
        let bergerak = false

        for (const p of Object.values(paksi)) {
            p.laju = (p.laju + (p.sasaran - p.kini) * KEKUATAN) * REDAMAN
            p.kini += p.laju
            bergerak ||= Math.abs(p.laju) > 0.005 || Math.abs(p.sasaran - p.kini) > 0.02
        }

        kad.style.setProperty('--x', `${paksi.x.kini}deg`)
        kad.style.setProperty('--y', `${paksi.y.kini}deg`)
        bingkai = bergerak ? requestAnimationFrame(gerak) : 0
    }
    const tuju = (x, y) => {
        paksi.x.sasaran = x
        paksi.y.sasaran = y
        bingkai ||= requestAnimationFrame(gerak)
    }

    pentas.addEventListener('pointermove', (e) => {
        const kotak = pentas.getBoundingClientRect()
        tuju(((e.clientY - kotak.top) / kotak.height - 0.5) * -14, ((e.clientX - kotak.left) / kotak.width - 0.5) * 18)
    })
    pentas.addEventListener('pointerleave', () => tuju(0, 0))
}

/** Cahaya kad kelas ikut tetikus (Vue Bits SpotlightCard). */
const sediakanCahaya = () => {
    for (const kad of document.querySelectorAll('[data-cahaya]')) {
        kad.addEventListener('pointermove', (e) => {
            const kotak = kad.getBoundingClientRect()
            kad.style.setProperty('--mx', `${e.clientX - kotak.left}px`)
            kad.style.setProperty('--my', `${e.clientY - kotak.top}px`)
        })
    }
}

/** Suis "Kelas" / "Jadual minggu". Nav bawah telefon membuka tab yang sama. */
const sediakanTab = () => {
    const suis = cari('[data-suis]')
    const tab = [...suis.querySelectorAll('[role=tab]')]

    const pilih = (dipilih) => {
        suis.classList.toggle('kedua', dipilih === tab[1])

        for (const t of tab) {
            const aktif = t === dipilih
            const panel = document.getElementById(t.getAttribute('aria-controls'))
            const baruDibuka = aktif && panel.hidden

            t.setAttribute('aria-selected', aktif)
            t.tabIndex = aktif ? 0 : -1
            panel.hidden = !aktif
            panel.classList.toggle('masuk', baruDibuka)
        }
    }

    suis.addEventListener('click', (e) => {
        const t = e.target.closest('[role=tab]')
        if (t) pilih(t)
    })
    suis.addEventListener('keydown', (e) => {
        if (!['ArrowLeft', 'ArrowRight'].includes(e.key)) return
        const lain = tab.find((t) => t !== document.activeElement)
        pilih(lain)
        lain.focus()
    })
    for (const pautan of document.querySelectorAll('[data-buka]')) {
        pautan.addEventListener('click', () => pilih(document.getElementById(pautan.dataset.buka)))
    }
}

/** Kunci `tema` dikongsi dengan dashboard (composables/useTema.js). */
const sediakanTema = () => {
    cari('[data-tema]').addEventListener('click', () => {
        const gelap = document.documentElement.classList.toggle('dark')
        localStorage.setItem('tema', gelap ? 'gelap' : 'cerah')
    })
}

/** Bintang logo di penutup berpusing ikut skrol, hanya semasa kelihatan. */
const sediakanBintang = () => {
    if (kurangGerak.matches) return

    const bintang = cari('.bintang')
    const pusing = () => bintang.style.setProperty('--pusing', `${bintang.getBoundingClientRect().top * 0.08}deg`)

    new IntersectionObserver(([{ isIntersecting }]) => {
        const tindakan = isIntersecting ? 'addEventListener' : 'removeEventListener'
        window[tindakan]('scroll', pusing, { passive: true })
    }).observe(bintang)
}

lukisQr()
sediakanImbasan()
sediakanCondong()
sediakanCahaya()
sediakanTab()
sediakanTema()
sediakanBintang()
