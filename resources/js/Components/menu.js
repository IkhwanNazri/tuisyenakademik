// Menu navigasi ikut role (dikongsi sidebar & bottom nav mobile).
// inertia: true  -> halaman Vue | false -> halaman Blade/Filament lama
// ikon: kunci ikon dalam Components/IkonMenu.vue
// kumpulan: tajuk + anak menu. bil = kunci dalam props 'bilMenu' (dikongsi HandleInertiaRequests)
// tengah: true = butang bulat di tengah bottom nav mobile
const MENU_STAF = [
    { label: 'Home', href: '/panel', inertia: true, ikon: 'home' },
    {
        kumpulan: 'Pelajar',
        anak: [
            { label: 'Pendaftaran', href: '/panel/pendaftaran', inertia: true, ikon: 'daftar', bil: 'daftar' },
            { label: 'Senarai Pelajar', href: '/panel/pelajar', inertia: true, ikon: 'pelajar', bil: 'pelajar' },
            { label: 'Senarai Kelas', href: '/panel/kelas', inertia: true, ikon: 'kelas' },
            { label: 'Markah', href: '/panel/markah', inertia: true, ikon: 'markah' },
            { label: 'Kad Pelajar', href: '/panel/kad-pelajar', inertia: true, ikon: 'kad' },
        ],
    },
    {
        kumpulan: 'Kehadiran',
        anak: [
            { label: 'Imbas QR', href: '/panel/imbas-qr', inertia: true, ikon: 'qr', tengah: true },
            { label: 'Kehadiran', href: '/panel/kehadiran', inertia: true, ikon: 'hadir' },
        ],
    },
    {
        kumpulan: 'Makluman',
        anak: [
            { label: 'Peringatan Kelas', href: '/panel/peringatan', inertia: true, ikon: 'peringatan' },
            { label: 'Banner', href: '/panel/banner', inertia: true, ikon: 'banner' },
        ],
    },
    {
        kumpulan: 'Kewangan',
        anak: [
            { label: 'Transaksi', href: '/panel/transaksi', inertia: true, ikon: 'bayar' },
        ],
    },
]

const MENU_USER = [
    { label: 'Home', href: '/dashboard', inertia: true, ikon: 'home' },
    { label: 'Jadual', href: '/user/jadual', inertia: true, ikon: 'jadual' },
    { label: 'Prestasi', href: '/user/prestasi', inertia: true, ikon: 'markah' },
    { label: 'Bayaran', href: '/user/bayaran', inertia: true, ikon: 'bayar' },
    { label: 'Sejarah', href: '/user/sejarah', inertia: false, ikon: 'sejarah' },
    { label: 'Peperiksaan', href: '/user/peperiksaan', inertia: false, ikon: 'exam' },
    { label: 'Profil', href: '/profile', inertia: true, ikon: 'profil' },
]

// Senarai rata (tanpa kumpulan): untuk bottom nav mobile
export const menuRata = (role) => menuUntuk(role).flatMap((m) => m.anak ?? [m])

export const menuUntuk = (role) => (['admin', 'superadmin'].includes(role) ? MENU_STAF : MENU_USER)

export const LABEL_ROLE = { superadmin: 'Superadmin', admin: 'Admin', user: 'Ibu bapa' }
