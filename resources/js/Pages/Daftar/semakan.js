// Semakan borang di browser (server tetap semak semula dalam DaftarController@register)

const wajib = (form, medan) => Object.fromEntries(
    Object.entries(medan).filter(([kunci]) => !form[kunci].trim()),
)

const semakKelas = (form) => wajib(form, { kelas: 'Sila pilih satu kelas dahulu.' })

const semakPelajar = (form) => {
    const ralat = wajib(form, {
        student_name: 'Sila isi nama penuh pelajar.',
        mykid: 'Sila isi nombor MyKid atau IC.',
        umur: 'Sila pilih umur pelajar.',
        gender: 'Sila pilih jantina pelajar.',
    })

    if (!ralat.mykid && form.mykid.replace(/\D/g, '').length !== 12) {
        ralat.mykid = 'Nombor MyKid mestilah 12 digit nombor.'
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
    if (ralat.kelas || ralat.harga_kelas) return 1
    if (['student_name', 'mykid', 'umur', 'gender'].some((kunci) => ralat[kunci])) return 2
    return 3
}

// Medan yang mungkin sudah didaftarkan, ikut langkah
const MEDAN_PENDUA = { 2: 'mykid', 3: 'guardian_email' }

/** Tanya server. Pulangkan nama medan yang sudah didaftarkan, atau null. */
export const semakSudahDaftar = async (langkah, form, sudahLogin) => {
    const medan = MEDAN_PENDUA[langkah]
    if (!medan || (medan === 'guardian_email' && sudahLogin)) return null

    try {
        const { data } = await window.axios.post('/daftar/semak', { [medan]: form[medan] })
        return data[medan] ? medan : null
    } catch {
        return null // talian putus: server semak semula semasa borang dihantar
    }
}
