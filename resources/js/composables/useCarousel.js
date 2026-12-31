// Logik carousel: leret, penunjuk, dan bertukar sendiri bila isian penunjuk penuh.
import { ref } from 'vue'

/** @param ambilBilangan fungsi yang pulangkan jumlah slaid */
export const useCarousel = (ambilBilangan) => {
    const jalur = ref(null) // elemen yang diskrol
    const semasa = ref(0)
    const berhenti = ref(false)

    const kira = () => { semasa.value = Math.round(jalur.value.scrollLeft / jalur.value.clientWidth) }
    const pergi = (i) => jalur.value.scrollTo({ left: i * jalur.value.clientWidth, behavior: 'smooth' })
    const seterusnya = () => pergi((semasa.value + 1) % ambilBilangan())

    // Pasang pada bekas: v-on="sentuhan"
    const jeda = () => { berhenti.value = true }
    const sambung = () => { berhenti.value = false }
    const sentuhan = { pointerdown: jeda, pointerup: sambung, pointercancel: sambung, pointerleave: sambung, focusin: jeda, focusout: sambung }

    return { jalur, semasa, berhenti, kira, pergi, seterusnya, sentuhan }
}
