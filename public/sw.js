// Service worker app Akademik Terbilang: notification, simpanan fail statik, halaman tanpa internet.
// Halaman dan data ibu bapa TIDAK disimpan: telefon mungkin dikongsi, dan baki yuran mesti yang terkini.
const SIMPANAN = 'terbilang-v4'
const ASAS = ['/offline.html', '/ikon-app/terbilang-192.png']

self.addEventListener('install', (e) => {
    self.skipWaiting()
    e.waitUntil(caches.open(SIMPANAN).then((c) => c.addAll(ASAS)))
})

self.addEventListener('activate', (e) => {
    e.waitUntil(
        caches.keys()
            .then((nama) => Promise.all(nama.filter((n) => n !== SIMPANAN).map((n) => caches.delete(n))))
            .then(() => self.clients.claim()),
    )
})

self.addEventListener('fetch', (e) => {
    const { request } = e
    const url = new URL(request.url)
    if (request.method !== 'GET' || url.origin !== self.location.origin) return

    if (request.mode === 'navigate') {
        e.respondWith(fetch(request).catch(() => caches.match('/offline.html')))
        return
    }

    // Nama fail build bertukar setiap kali kod berubah, jadi selamat disimpan
    if (url.pathname.startsWith('/build/assets/') || url.pathname.startsWith('/ikon-app/')) {
        e.respondWith(caches.match(request).then((ada) => ada ?? fetch(request).then((jawapan) => {
            if (jawapan.ok) {
                const salinan = jawapan.clone()
                e.waitUntil(caches.open(SIMPANAN).then((c) => c.put(request, salinan)))
            }
            return jawapan
        })))
    }
})

// Mesej dari App\Services\PushAuto: { tajuk, isi, pautan, gambar, tag }
self.addEventListener('push', (e) => {
    let m = {}
    try { m = e.data?.json() ?? {} } catch { /* mesej rosak: papar tajuk biasa */ }

    e.waitUntil(self.registration.showNotification(m.tajuk ?? 'Akademik Terbilang', {
        body: m.isi ?? '',
        icon: '/ikon-app/terbilang-192.png',
        badge: '/ikon-app/lencana-96.png',
        image: m.gambar,
        tag: m.tag,
        renotify: Boolean(m.tag),
        lang: 'ms',
        data: { pautan: m.pautan },
    }))
})

self.addEventListener('notificationclick', (e) => {
    e.notification.close()
    const url = new URL(e.notification.data?.pautan ?? '/dashboard', self.location.origin)
    const tuju = url.origin === self.location.origin ? url.href : '/dashboard'

    e.waitUntil(self.clients.matchAll({ type: 'window' }).then(async (tetingkap) => {
        const ada = tetingkap[0]
        if (!ada) return self.clients.openWindow(tuju)
        await ada.focus()
        return ada.navigate(tuju).catch(() => self.clients.openWindow(tuju))
    }))
})
