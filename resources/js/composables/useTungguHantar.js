import { onBeforeUnmount, watch } from 'vue'
import { router } from '@inertiajs/vue3'

/** Selagi ada mesej "menunggu", muat semula data setiap 2 saat supaya status bertukar sendiri. */
export function useTungguHantar(adaMenunggu, only) {
    let pemasa
    const berhenti = () => clearInterval(pemasa)

    watch(adaMenunggu, (ada) => {
        berhenti()
        if (ada) pemasa = setInterval(() => router.reload({ only }), 2000)
    }, { immediate: true })

    onBeforeUnmount(berhenti)
}
