// Logik jadual telefon: minggu, hari dipilih, dan kelas pada hari itu.
import { computed, ref } from 'vue'
import { useAlertKelas } from './useAlertKelas.js'
import { dariKunci, kunciTarikh, mulaPada } from './kelas.js'

const HARI = ['Isn', 'Sel', 'Rab', 'Kha', 'Jum', 'Sab', 'Ahd']
const WARNA = ['ungu', 'kuning', 'biru', 'jambu'] // ikut urutan anak

const tambahHari = (tarikh, n) => {
    const d = dariKunci(tarikh)
    d.setDate(d.getDate() + n)
    return kunciTarikh(d)
}
const isninMinggu = (tarikh) => tambahHari(tarikh, -((dariKunci(tarikh).getDay() + 6) % 7))

/** "8.00pm" -> minit sejak tengah malam. Tiada masa = 0 */
const minit = (masa) => {
    const [jam, min] = mulaPada(masa ?? '') ?? [0, 0]
    return jam * 60 + min
}

/**
 * @param ambilAnak fungsi yang pulangkan [{ daftar_id, nama, kelas }]
 * @param ambilKalendar fungsi yang pulangkan [{ id, tarikh, tajuk, sub, jenis }]
 */
export const useJadualMinggu = (ambilAnak, ambilKalendar) => {
    const kini = new Date()
    const hariIni = kunciTarikh(kini)
    const minitKini = kini.getHours() * 60 + kini.getMinutes()
    const dipilih = ref(hariIni)
    const { senarai: peringatan } = useAlertKelas()

    // Semua kelas setiap anak + acara pusat. Peringatan admin menambah topik dan boleh menukar masa.
    const semua = computed(() => {
        const kelas = ambilAnak().flatMap((anak, i) => {
            const milikAnak = (x) => x.kelas === anak.kelas
            const alert = new Map(peringatan.value.filter(milikAnak).map((p) => [p.tarikh, p]))
            const biasa = ambilKalendar().filter((k) => k.jenis === 'kelas' && k.tajuk === anak.kelas)
            const tarikh = new Set([...biasa.map((k) => k.tarikh), ...alert.keys()])

            return [...tarikh].map((t) => {
                const masa = alert.get(t)?.masa ?? biasa.find((k) => k.tarikh === t).sub
                return { id: `${anak.daftar_id}-${t}`, tarikh: t, masa, anak, warna: WARNA[i % WARNA.length], topik: alert.get(t)?.topik, nota: alert.get(t)?.nota }
            })
        })
        const acara = ambilKalendar().filter((k) => k.jenis === 'acara').map((k) => ({ id: k.id, tarikh: k.tarikh, masa: '', acara: k.tajuk, warna: 'biru' }))

        return [...kelas, ...acara]
            .map((k) => {
                const [mula, tamat] = k.masa.split(' - ')
                return { ...k, mula, tamat, minitMula: minit(mula), minitTamat: minit(tamat) }
            })
            .sort((a, b) => a.tarikh.localeCompare(b.tarikh) || a.minitMula - b.minitMula)
    })

    const minggu = computed(() => {
        const isnin = isninMinggu(dipilih.value)
        return HARI.map((label, i) => {
            const tarikh = tambahHari(isnin, i)
            return {
                label, tarikh,
                nombor: dariKunci(tarikh).getDate(),
                cuti: i > 4,
                hariIni: tarikh === hariIni,
                warna: [...new Set(semua.value.filter((k) => k.tarikh === tarikh).map((k) => k.warna))],
            }
        })
    })

    const kelasHari = computed(() => semua.value.filter((k) => k.tarikh === dipilih.value))
    const selepas = computed(() => semua.value.filter((k) => k.tarikh > dipilih.value).slice(0, 4))

    /** Kelas sebelum penanda "Sekarang". -1 = bukan hari ini, jadi tiada penanda */
    const kedudukanKini = computed(() => (dipilih.value === hariIni ? kelasHari.value.filter((k) => k.minitTamat <= minitKini).length : -1))
    const sedangJalan = (k) => k.tarikh === hariIni && k.minitMula <= minitKini && minitKini < k.minitTamat

    const tukarMinggu = (n) => { dipilih.value = tambahHari(dipilih.value, n * 7) }

    return { hariIni, dipilih, minggu, kelasHari, selepas, kedudukanKini, sedangJalan, tukarMinggu }
}
