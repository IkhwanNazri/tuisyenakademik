// Notis ibu bapa: alert kelas dari admin dan yuran yang belum dibayar.
// "Sudah baca" disimpan pada peranti ini dan memadam lencana loceng.
// Yuran kekal dalam senarai notis sehingga dibayar, tetapi lencananya hanya muncul semula bila bulan atau baki berubah.
import { computed, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'

const NAMA_SIMPANAN = 'alert-kelas-dibaca'

const muat = () => {
    try { return JSON.parse(localStorage.getItem(NAMA_SIMPANAN)) ?? [] } catch { return [] }
}
const dibaca = ref(muat())

const kunciYuran = (y) => `yuran-${y.daftar_id}-${y.tahun}-${y.bulan}-${y.baki}`

export const useAlertKelas = () => {
    const page = usePage()
    const senarai = computed(() => page.props.alertKelas ?? [])
    const belumBaca = computed(() => senarai.value.filter((a) => !dibaca.value.includes(a.kunci)))

    const yuranBelum = computed(() => page.props.yuranBelum ?? []) // semua anak
    const yuranBelumBaca = computed(() => yuranBelum.value.filter((y) => !dibaca.value.includes(kunciYuran(y))))
    const bilNotis = computed(() => belumBaca.value.length + yuranBelumBaca.value.length)
    const semuaKunci = () => [...senarai.value.map((a) => a.kunci), ...yuranBelum.value.map(kunciYuran)]

    const baca = (kunci) => {
        // Simpan kunci yang masih wujud sahaja supaya senarai tidak membesar
        const wujud = semuaKunci()
        dibaca.value = [...new Set([...dibaca.value, ...kunci])].filter((k) => wujud.includes(k))
        localStorage.setItem(NAMA_SIMPANAN, JSON.stringify(dibaca.value))
    }

    /** Anak ini dibuka: peringatan kelas dan yurannya sudah dipapar, jadi dikira dibaca. */
    const bacaAnak = (anak) => baca([
        ...belumBaca.value.filter((a) => a.kelas === anak.kelas).map((a) => a.kunci),
        ...yuranBelumBaca.value.filter((y) => y.daftar_id === anak.daftar_id).map(kunciYuran),
    ])
    const adaBelumBaca = (anak) => belumBaca.value.some((a) => a.kelas === anak.kelas)
        || yuranBelumBaca.value.some((y) => y.daftar_id === anak.daftar_id)

    return { senarai, belumBaca, yuranBelum, bilNotis, baca, bacaAnak, adaBelumBaca, bacaSemua: () => baca(semuaKunci()) }
}
