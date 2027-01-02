// Ikon penuh warna untuk pintasan Home telefon: garisan Biskit + isian rata di belakangnya.
// isian: [bentuk, warna]. Bentuk = nombor laluan dalam ikon Biskit (mula 0), atau laluan SVG sendiri.
import { ikonBuku, ikonCarta, ikonDompet, ikonHadir, ikonKadBank, ikonKalendar, ikonKelas, ikonLagi, ikonLoceng, ikonPelajar, ikonQr, ikonSejarah, ikonTambahOrang } from './biskit.js'

const HIJAU = '#3DD598'
const BIRU = '#5AB2FF'
const UNGU = '#A57BFF'
const KUNING = '#FFD02E'
const OREN = '#FF9F45'
const MERAH = '#FF5C75'
const JAMBU = '#FF8FC7'
const PUTIH = 'var(--ikon-putih)' // gelap sedikit dalam mod gelap, supaya garisan nampak

const KEPALA_KAD = 'M2 8.5C2.05 6.3 2.2 5.06 2.88 4.38C3.76 3.5 5.17 3.5 8 3.5H16C18.83 3.5 20.24 3.5 21.12 4.38C21.8 5.06 21.95 6.3 22 8.5Z'
const KEPALA_KALENDAR = 'M3 9C3.1 6.6 3.4 4.9 4.17 4.17C5.34 3 7.23 3 11 3H13C16.77 3 18.66 3 19.83 4.17C20.6 4.9 20.9 6.6 21 9Z'
const HELAIAN_BUKU = 'M3.53 18.4C3.7 17 4.87 16 6.27 16H20.5C20.5 18.4 20.5 19.3 20.1 20.1C19.2 21.9 18 22 14.9 22H9.1C5.5 22 3.7 22 3.53 18.4Z'
const MUKA_JAM = 'M1 12A11 11 0 1 0 23 12A11 11 0 1 0 1 12Z'

export const warnaBayar = { garis: ikonKadBank, isian: [[3, HIJAU], [KEPALA_KAD, KUNING]] }
export const warnaQr = { garis: ikonQr, isian: [[0, UNGU], [1, KUNING], [2, BIRU]] }
export const warnaHadir = { garis: ikonHadir, isian: [[3, PUTIH], [KEPALA_KALENDAR, BIRU]] }
export const warnaYuran = { garis: ikonDompet, isian: [[0, HIJAU], [1, UNGU], [2, KUNING]] }
export const warnaUjian = { garis: ikonBuku, isian: [[2, JAMBU], [HELAIAN_BUKU, PUTIH]] }
export const warnaSejarah = { garis: ikonSejarah, isian: [[MUKA_JAM, OREN]] }
export const warnaNotis = { garis: ikonLoceng, isian: [[0, MERAH], [1, KUNING]] }
export const warnaLagi = { garis: ikonLagi, isian: [[0, MERAH], [1, KUNING], [2, BIRU], [3, HIJAU]] }
export const warnaPelajar = { garis: ikonPelajar, isian: [[0, KUNING], [1, UNGU]] }
export const warnaJadual = { garis: ikonKalendar, isian: [[7, PUTIH], [KEPALA_KALENDAR, MERAH]] }
export const warnaDaftar = { garis: ikonTambahOrang, isian: [[0, KUNING], [1, JAMBU]] }
export const warnaKelas = { garis: ikonKelas, isian: [[4, HIJAU]] }
export const warnaMarkah = { garis: ikonCarta, isian: [[1, BIRU], [2, KUNING], [3, MERAH]] }
