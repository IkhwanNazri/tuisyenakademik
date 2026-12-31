// Fungsi bantu nama anak dan masa kelas (hero, kad kelas, alert).

const AWALAN = ['muhammad', 'mohamad', 'mohammad', 'mohd', 'muhamad', 'nur', 'nurul', 'ahmad']

/** "Muhammad Ali bin Abu" -> "Ali" */
export const namaPendek = (nama) => {
    const kata = nama.trim().split(/\s+/)
    return kata.length > 1 && AWALAN.includes(kata[0].toLowerCase()) && !['bin', 'binti'].includes(kata[1].toLowerCase()) ? kata[1] : kata[0]
}

/** "8.00pm - 10.00pm" -> [20, 0] */
export const mulaPada = (masa) => {
    const [, jam, minit, apm] = masa.match(/(\d{1,2})[.:](\d{2})\s*([ap]m)/i) ?? []
    if (!jam) return null
    return [(Number(jam) % 12) + (apm.toLowerCase() === 'pm' ? 12 : 0), Number(minit)]
}

/** Date -> "2026-12-31" (waktu tempatan) */
export const kunciTarikh = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`

/** "2026-12-31" -> Date tengah malam waktu tempatan */
export const dariKunci = (tarikh) => new Date(`${tarikh}T00:00:00`)

const tarikhKelas = (kelas) => new Date(`${kelas.tarikh}T00:00:00`)

const beza = (kelas) => {
    const hariIni = new Date()
    hariIni.setHours(0, 0, 0, 0)
    return Math.round((tarikhKelas(kelas) - hariIni) / 86400000)
}

/** "malam ini", "hari ini", "esok", "Khamis ini" atau "7 Januari" */
export const bilaKelas = (kelas) => {
    const hari = beza(kelas)
    if (hari === 0) return (mulaPada(kelas.masa)?.[0] ?? 0) >= 19 ? 'malam ini' : 'hari ini'
    if (hari === 1) return 'esok'
    if (hari < 7) return `${tarikhKelas(kelas).toLocaleDateString('ms-MY', { weekday: 'long' })} ini`
    return tarikhKelas(kelas).toLocaleDateString('ms-MY', { day: 'numeric', month: 'long' })
}

/** Simpan kelas ke kalendar telefon, dengan penggera sejam sebelum mula. */
export const simpanKeKalendar = (kelas, nama) => {
    const mula = tarikhKelas(kelas)
    const [jam, minit] = mulaPada(kelas.masa) ?? [8, 0]
    mula.setHours(jam, minit)

    const cap = (d) => `${d.toISOString().replace(/[-:]/g, '').split('.')[0]}Z`
    const bersih = (teks) => teks.replace(/([,;\\])/g, '\\$1')
    const isi = [
        'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Akademik Terbilang//Kelas//MS',
        'BEGIN:VEVENT', `UID:${kelas.tarikh}-${encodeURIComponent(kelas.kelas)}@akademikterbilang`, `DTSTAMP:${cap(new Date())}`,
        `DTSTART:${cap(mula)}`, 'DURATION:PT2H', `SUMMARY:${bersih(`${kelas.kelas} (${nama})`)}`,
        ...(kelas.topik ? [`DESCRIPTION:${bersih(kelas.topik)}`] : []),
        'BEGIN:VALARM', 'ACTION:DISPLAY', 'TRIGGER:-PT1H', 'DESCRIPTION:Kelas bermula dalam sejam', 'END:VALARM',
        'END:VEVENT', 'END:VCALENDAR',
    ].join('\r\n')

    const pautan = Object.assign(document.createElement('a'), {
        href: URL.createObjectURL(new Blob([isi], { type: 'text/calendar' })),
        download: `kelas-${kelas.tarikh}.ics`,
    })
    pautan.click()
    setTimeout(() => URL.revokeObjectURL(pautan.href), 1000)
}
