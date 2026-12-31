// Alert kelas dari admin. "Sudah baca" disimpan pada peranti ini.
import { computed, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'

const NAMA_SIMPANAN = 'alert-kelas-dibaca'

const muat = () => {
    try { return JSON.parse(localStorage.getItem(NAMA_SIMPANAN)) ?? [] } catch { return [] }
}
const dibaca = ref(muat())

export const useAlertKelas = () => {
    const page = usePage()
    const senarai = computed(() => page.props.alertKelas ?? [])
    const belumBaca = computed(() => senarai.value.filter((a) => !dibaca.value.includes(a.kunci)))

    const baca = (kunci) => {
        // Simpan kunci yang masih wujud sahaja supaya senarai tidak membesar
        const wujud = senarai.value.map((a) => a.kunci)
        dibaca.value = [...new Set([...dibaca.value, ...kunci])].filter((k) => wujud.includes(k))
        localStorage.setItem(NAMA_SIMPANAN, JSON.stringify(dibaca.value))
    }

    return { senarai, belumBaca, baca, bacaSemua: () => baca(senarai.value.map((a) => a.kunci)) }
}
