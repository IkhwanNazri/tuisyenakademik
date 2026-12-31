// Menu navigasi ikut role (dikongsi sidebar & bottom nav mobile).
// inertia: true  -> halaman Vue | false -> halaman Blade/Filament lama
// ikon: kunci ikon dalam Components/IkonMenu.vue
// kumpulan: tajuk + anak menu. bil = kunci dalam props 'bilMenu' (dikongsi HandleInertiaRequests)
// dalam: halaman lain yang turut menyalakan menu ini

// Kad dalam halaman Setting (/panel/setting). Tidak dipapar satu per satu dalam sidebar.
export const KAD_SETTING = [
    { label: 'Banner', href: '/panel/banner', ikon: 'banner', teks: 'Pengumuman di dashboard ibu bapa' },
    { label: 'Imbas QR', href: '/panel/imbas-qr', ikon: 'qr', teks: 'Rekod kehadiran guna kamera' },
    { label: 'Peringatan kelas', href: '/panel/peringatan', ikon: 'peringatan', teks: 'Hantar notis dan WhatsApp' },
    { label: 'Kad pelajar', href: '/panel/kad-pelajar', ikon: 'kad', teks: 'Cetak kad dengan kod QR' },
    { label: 'Profil', href: '/profile', ikon: 'profil', teks: 'Nama, emel dan password' },
]

// Butang bulat di tengah nav bawah telefon (staf)
export const MENU_IMBAS = { label: 'Imbas QR', href: '/panel/imbas-qr', inertia: true, ikon: 'qr' }

const MENU_STAF = [
    { label: 'Home', href: '/panel', inertia: true, ikon: 'home' },
    {
        kumpulan: 'Pelajar',
        anak: [
            { label: 'Pendaftaran', href: '/panel/pendaftaran', inertia: true, ikon: 'daftar', bil: 'daftar' },
            { label: 'Senarai Pelajar', href: '/panel/pelajar', inertia: true, ikon: 'pelajar', bil: 'pelajar' },
            { label: 'Senarai Kelas', href: '/panel/kelas', inertia: true, ikon: 'kelas' },
            { label: 'Kehadiran', href: '/panel/kehadiran', inertia: true, ikon: 'hadir' },
            { label: 'Markah', href: '/panel/markah', inertia: true, ikon: 'markah' },
            { label: 'Ujian', href: '/panel/ujian', inertia: true, ikon: 'exam' },
        ],
    },
    {
        kumpulan: 'Pengurusan',
        anak: [
            { label: 'Guru', href: '/panel/guru', inertia: true, ikon: 'guru' },
            { label: 'Transaksi', href: '/panel/transaksi', inertia: true, ikon: 'bayar' },
            { label: 'Setting', href: '/panel/setting', inertia: true, ikon: 'setting', dalam: KAD_SETTING.map((k) => k.href) },
        ],
    },
]

const MENU_GURU = [
    { label: 'Home', href: '/guru', inertia: true, ikon: 'home' },
    { label: 'Jadual', href: '/guru/jadual', inertia: true, ikon: 'jadual' },
    { label: 'Pelajar', href: '/guru/pelajar', inertia: true, ikon: 'pelajar' },
    { label: 'Imbas QR', href: '/guru/imbas-qr', inertia: true, ikon: 'qr' },
    { label: 'Profil', href: '/profile', inertia: true, ikon: 'profil' },
]

const MENU_USER = [
    { label: 'Home', href: '/dashboard', inertia: true, ikon: 'home' },
    { label: 'Jadual', href: '/user/jadual', inertia: true, ikon: 'jadual' },
    { label: 'Prestasi', href: '/user/prestasi', inertia: true, ikon: 'markah' },
    { label: 'Bayaran', href: '/user/bayaran', inertia: true, ikon: 'bayar' },
    { label: 'Sejarah', href: '/user/sejarah', inertia: true, ikon: 'sejarah' },
    { label: 'Ujian', href: '/user/peperiksaan', inertia: true, ikon: 'exam' },
    { label: 'Profil', href: '/profile', inertia: true, ikon: 'profil' },
]

const MENU_IKUT_ROLE = { superadmin: MENU_STAF, admin: MENU_STAF, guru: MENU_GURU, user: MENU_USER }

// Senarai rata (tanpa kumpulan): untuk bottom nav mobile
export const menuRata = (role) => menuUntuk(role).flatMap((m) => m.anak ?? [m])

export const menuUntuk = (role) => MENU_IKUT_ROLE[role] ?? MENU_USER

/** Menu ini sedang dibuka? url = usePage().url */
export const menuAktif = (menu, url) => {
    const laluan = url.split('?')[0]
    return laluan === menu.href || (menu.dalam ?? []).includes(laluan)
}

export const LABEL_ROLE = { superadmin: 'Superadmin', admin: 'Admin', guru: 'Guru', user: 'Ibu bapa' }
