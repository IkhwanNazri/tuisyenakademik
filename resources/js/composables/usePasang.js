// Pasang laman ini sebagai app (PWA). Android/desktop: butang terus. iPhone: ibu bapa buat sendiri melalui Share.
import { ref } from 'vue'

export const dalamApp = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true
export const iphone = /iphone|ipad|ipod/i.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1)

const jemputan = ref(null) // browser memberi ini jika app boleh dipasang

// Dimuat dari inertia.js kerana jemputan ini datang sekali sahaja, awal
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault()
    jemputan.value = e
})
window.addEventListener('appinstalled', () => { jemputan.value = null })

export const usePasang = () => ({
    jemputan,
    pasang: async () => {
        await jemputan.value.prompt()
        jemputan.value = null // hanya boleh diguna sekali
    },
})
