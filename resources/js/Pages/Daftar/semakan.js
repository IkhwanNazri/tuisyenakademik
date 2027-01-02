// Semakan borang di browser (server tetap semak semula dalam DaftarController@register)

const wajib = (form, medan) => Object.fromEntries(
    Object.entries(medan).filter(([kunci]) => !form[kunci].trim()),
)

const cukup12 = (ic) => ic.replace(/\D/g, '').length === 12

/** Bayaran sebahagian: sekurang-kurangnya separuh, tidak lebih daripada jumlah. */
const semakAmaun = (form, jumlah) => {
    const minimum = Math.ceil(jumlah * 50) / 100
    const amaun = Number(form.amaun)

    return form.cara === 'sebahagian' && !(amaun >= minimum && amaun <= jumlah)
        ? { amaun: `Masukkan jumlah antara RM${minimum} dan RM${jumlah}.` }
        : {}
}

const semakKelas = (form, { pilihSubjek, subjekBebas, tahap = [], jumlah }) => ({
    ...semakAmaun(form, jumlah),
    ...wajib(form, { kelas: 'Sila pilih satu kelas dahulu.' }),
    ...(tahap.length && !form.tingkatan ? { tingkatan: `Sila pilih ${tahap.join(' atau ')}.` } : {}),
    ...(pilihSubjek && form.subjek.length !== pilihSubjek ? { subjek: `Sila pilih ${pilihSubjek} subjek.` } : {}),
    ...(subjekBebas && !form.subjek.length ? { subjek: 'Sila pilih sekurang-kurangnya 1 subjek.' } : {}),
})

const semakPelajar = (form) => {
    const ralat = wajib(form, {
        student_name: 'Sila isi nama penuh pelajar.',
        umur: 'Sila pilih umur pelajar.',
        gender: 'Sila pilih jantina pelajar.',
    })

    // Tidak wajib, tetapi "Tiada" mesti ditekan supaya medan kosong bukan kerana terlupa
    if (!form.tiada_mykid && !cukup12(form.mykid)) {
        ralat.mykid = form.mykid.trim() ? 'Nombor MyKid mestilah 12 digit nombor.' : 'Isi nombor, atau tekan "Tiada" jika belum ada.'
    }

    return ralat
}

const semakPenjaga = (form, { sudahLogin, passwordMinimum }) => {
    const ralat = wajib(form, {
        guardian_first_name: 'Sila isi nama penuh penjaga.',
        guardian_mobile: 'Sila isi nombor telefon.',
        alamat: 'Sila isi alamat kediaman pelajar.',
        guardian_email: 'Sila isi alamat email.',
    })

    if (!ralat.guardian_email && !/^\S+@\S+\.\S+$/.test(form.guardian_email)) {
        ralat.guardian_email = 'Format email tidak sah. Contoh: ali@gmail.com'
    }
    if (sudahLogin) return ralat // tiada password baru

    if (!cukup12(form.guardian_ic)) {
        ralat.guardian_ic = form.guardian_ic.trim() ? 'No. IC mestilah 12 digit nombor.' : 'Sila isi No. IC penjaga.'
    }
    if (form.password.length < passwordMinimum) {
        ralat.password = `Password mestilah sekurang-kurangnya ${passwordMinimum} aksara.`
    }
    if (form.password !== form.password_confirmation) {
        ralat.password_confirmation = 'Pengesahan password tidak sepadan.'
    }

    return ralat
}

const SEMAKAN = { 1: semakKelas, 2: semakPelajar, 3: semakPenjaga }

/** Pulangkan { medan: mesej } bagi satu langkah. Kosong = lengkap. */
export const semakLangkah = (langkah, form, pilihan) => SEMAKAN[langkah](form, pilihan)

/** Langkah mana yang mengandungi ralat dari server. */
export const langkahBagiRalat = (ralat) => {
    if (ralat.kelas || ralat.tingkatan || ralat.harga_kelas || ralat.amaun || Object.keys(ralat).some((kunci) => kunci.startsWith('subjek'))) return 1
    if (['student_name', 'mykid', 'umur', 'gender'].some((kunci) => ralat[kunci])) return 2
    return 3
}

// Medan yang mungkin sudah didaftarkan, ikut langkah
const MEDAN_PENDUA = { 2: ['mykid'], 3: ['guardian_ic', 'guardian_email'] }

/** Tanya server. Pulangkan nama medan yang sudah didaftarkan, atau null. */
export const semakSudahDaftar = async (langkah, form, sudahLogin) => {
    const medan = (MEDAN_PENDUA[langkah] ?? []).filter((kunci) => form[kunci].trim())
    if (!medan.length || (langkah === 3 && sudahLogin)) return null

    try {
        const { data } = await window.axios.post('/daftar/semak', Object.fromEntries(medan.map((kunci) => [kunci, form[kunci]])))
        return medan.find((kunci) => data[kunci]) ?? null
    } catch {
        return null // talian putus: server semak semula semasa borang dihantar
    }
}
