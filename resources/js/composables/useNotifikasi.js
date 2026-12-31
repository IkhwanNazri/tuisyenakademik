// Notification app pada telefon ini. Server: LanggananPushController, penerima mesej: public/sw.js
import { ref } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import { dalamApp, iphone } from './usePasang.js'

const MAHU = 'notifikasi-hidup' // ibu bapa pernah menghidupkannya pada telefon ini
const disokong = 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window

// semak | tiada (browser tidak menyokong) | pasang (iPhone: tambah ke Home Screen dahulu) | mati | hidup | disekat
const status = ref('semak')
const ralat = ref('')
let dimulakan = false

const kunciKeBait = (kunci) => {
    const teks = atob((kunci + '='.repeat((4 - (kunci.length % 4)) % 4)).replace(/-/g, '+').replace(/_/g, '/'))
    return Uint8Array.from(teks, (c) => c.charCodeAt(0))
}

const panggil = async (method, data) => {
    const xsrf = decodeURIComponent(document.cookie.match(/XSRF-TOKEN=([^;]+)/)?.[1] ?? '')
    const jawapan = await fetch('/notifikasi', {
        method,
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-XSRF-TOKEN': xsrf },
        body: JSON.stringify(data),
    })
    if (!jawapan.ok) throw new Error(`Notifikasi: server menjawab ${jawapan.status}`)
}

// Server notification Google/Apple kadang tidak menjawab: jangan tunggu selamanya
const HAD_TUNGGU = 20000
const hadMasa = (janji) => {
    let pemasa
    const tamat = new Promise((_, tolak) => { pemasa = setTimeout(() => tolak(new Error('Notifikasi: terlalu lama')), HAD_TUNGGU) })
    return Promise.race([janji, tamat]).finally(() => clearTimeout(pemasa))
}

const daftarTelefon = async (kunci) => {
    const sw = await navigator.serviceWorker.ready
    const pilihan = { userVisibleOnly: true, applicationServerKey: kunciKeBait(kunci) }
    let langganan

    try {
        langganan = await sw.pushManager.subscribe(pilihan)
    } catch (e) {
        // Kunci server sudah bertukar: buang yang lama, langgan semula
        const lama = await sw.pushManager.getSubscription()
        if (!lama) throw e
        await lama.unsubscribe()
        langganan = await sw.pushManager.subscribe(pilihan)
    }

    await panggil('POST', langganan.toJSON())
}

/** Boleh keluarkan kotak Allow / Don't allow telefon? Tidak jika sudah pernah dijawab, atau iPhone belum pasang app. */
export const bolehTanyaIzin = () => disokong && Notification.permission === 'default'

/**
 * Onboarding, sebelum login: tanya izin sahaja. Telefon didaftarkan selepas login oleh mula().
 * Mesti dipanggil terus dari tekanan butang. Pulangkan true jika dibenarkan.
 */
export const tanyaIzin = async () => {
    const izin = await Notification.requestPermission()
    if (izin === 'granted') localStorage.setItem(MAHU, '1')
    return izin === 'granted'
}

const langgan = (kunci) => hadMasa(daftarTelefon(kunci))

export const useNotifikasi = () => {
    const kunci = usePage().props.kunciPush

    const mula = async () => {
        if (dimulakan) return
        dimulakan = true
        if (!kunci) { status.value = 'tiada'; return }
        if (!disokong) { status.value = iphone && !dalamApp ? 'pasang' : 'tiada'; return }
        if (Notification.permission === 'denied') { status.value = 'disekat'; return }

        const mahu = Notification.permission === 'granted' && localStorage.getItem(MAHU)
        status.value = mahu ? 'hidup' : 'mati'
        // Hantar semula setiap kali dibuka: alamat telefon atau akaun mungkin sudah bertukar
        if (mahu) langgan(kunci).catch(() => { status.value = 'mati' })
    }

    const hidupkan = async () => {
        ralat.value = ''
        const izin = await Notification.requestPermission()
        if (izin !== 'granted') {
            status.value = izin === 'denied' ? 'disekat' : 'mati'
            return
        }
        try {
            await langgan(kunci)
            localStorage.setItem(MAHU, '1')
            status.value = 'hidup'
        } catch {
            ralat.value = 'Notification tidak dapat dihidupkan. Semak internet dan cuba lagi.'
        }
    }

    const matikan = async () => {
        localStorage.removeItem(MAHU)
        status.value = 'mati'
        const langganan = await (await navigator.serviceWorker.ready).pushManager.getSubscription()
        if (!langganan) return
        await panggil('DELETE', { endpoint: langganan.endpoint }).catch(() => {})
        await langganan.unsubscribe()
    }

    mula()
    return { status, ralat, hidupkan, matikan }
}

/** Log keluar: telefon ini berhenti menerima. Bila login semula, ia hidup sendiri. */
export const berhentiBilaLogKeluar = () => router.on('before', ({ detail: { visit } }) => {
    if (visit.url.pathname !== '/logout' || !disokong) return
    dimulakan = false
    navigator.serviceWorker.getRegistration().then((sw) => sw?.pushManager.getSubscription()).then((l) => l?.unsubscribe())
})
