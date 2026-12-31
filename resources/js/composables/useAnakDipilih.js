// Anak yang dipilih, dikongsi semua halaman ibu bapa (home, bayaran, QR, prestasi).
// Disimpan untuk sesi tab ini sahaja.
import { computed, ref } from 'vue'

const NAMA_SIMPANAN = 'anak-dipilih'
const pilihan = ref(Number(sessionStorage.getItem(NAMA_SIMPANAN)) || null)

/** @param ambilAnak fungsi yang pulangkan [{ daftar_id }] */
export const useAnakDipilih = (ambilAnak) => {
    const dipilih = computed({
        // Pilihan lama mungkin milik akaun lain, jadi mesti ada dalam senarai
        get: () => ambilAnak().find((a) => a.daftar_id === pilihan.value)?.daftar_id ?? ambilAnak()[0]?.daftar_id,
        set: (id) => {
            pilihan.value = id
            sessionStorage.setItem(NAMA_SIMPANAN, id)
        },
    })
    const semasa = computed(() => ambilAnak().find((a) => a.daftar_id === dipilih.value) ?? null)

    return { dipilih, semasa }
}
