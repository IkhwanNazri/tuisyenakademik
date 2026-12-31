// Pemalar & fungsi bantu papan pemuka (gaya sama dengan sistem laporan pegawai bertugas).
import { faCalendarCheck, faHourglassHalf, faWallet, faMoneyBillTrendUp, faUserGraduate } from '@fortawesome/free-solid-svg-icons'

export const nombor = (n) => new Intl.NumberFormat('ms-MY').format(n ?? 0)

const ymd = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`

// Isnin & Ahad bagi minggu semasa
const mingguIni = () => {
    const kini = new Date()
    const isnin = new Date(kini.getFullYear(), kini.getMonth(), kini.getDate() - ((kini.getDay() + 6) % 7))
    const ahad = new Date(isnin.getFullYear(), isnin.getMonth(), isnin.getDate() + 6)
    return { isnin, ahad }
}

// "08/12 – 14/12/2026"
export const labelJulatMinggu = () => {
    const { isnin, ahad } = mingguIni()
    const f = (d, tahun) => d.toLocaleDateString('ms-MY', { day: '2-digit', month: '2-digit', ...(tahun && { year: 'numeric' }) })
    return `${f(isnin)} – ${f(ahad, true)}`
}

// Bilangan kelas dalam minggu semasa (Isnin - Ahad)
export const kiraAcaraMingguIni = (kalender) => {
    const { isnin, ahad } = mingguIni()
    return kalender.filter((a) => a.jenis === 'kelas' && a.tarikh >= ymd(isnin) && a.tarikh <= ymd(ahad)).length
}

const TEMA_AVATAR = ['ungu', 'jambu', 'kuning', 'biru']
export const temaAvatar = (i) => TEMA_AVATAR[i % TEMA_AVATAR.length]

// Ikon kad statistik ikut `kunci`
export const IKON_KAD = {
    pelajar: { ikon: faUserGraduate, tema: 'kuning' }, // kad ungu penuh: ikon kuning supaya jelas
    daftar: { ikon: faHourglassHalf, tema: 'merah' },
    kutipan: { ikon: faMoneyBillTrendUp, tema: 'hijau' },
    baki: { ikon: faWallet, tema: 'kuning' },
    hadir: { ikon: faCalendarCheck, tema: 'biru' },
}

// Warna lencana status
export const NADA = {
    jaya: 'bg-[#E3F5EC] text-[#1F7A4D] dark:bg-emerald-500/15 dark:text-emerald-300',
    amaran: 'bg-[#FEF3C7] text-[#8A5A00] dark:bg-amber-500/15 dark:text-amber-300',
    bahaya: 'bg-[#FDE8E8] text-[#B42318] dark:bg-rose-500/15 dark:text-rose-300',
}

// Kelas Tailwind dikongsi kad putih standard
export const KAD_PUTIH = 'h-full bentuk-kad bg-white/80 dark:bg-[#1A1826] ring-1 ring-white/80 dark:ring-white/[.06] shadow-[0_12px_30px_-22px_rgba(60,35,130,.4)] dark:shadow-none p-5'
