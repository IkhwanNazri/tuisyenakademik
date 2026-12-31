// Menu navigasi ikut role (dikongsi sidebar & bottom nav mobile).
// inertia: true  -> halaman Vue | false -> halaman Blade/Filament lama
// ikon: kunci ikon dalam Components/IkonMenu.vue
// kumpulan: tajuk + anak menu. bil = kunci dalam props 'bilMenu' (dikongsi HandleInertiaRequests)
const MENU_STAF = [
    { label: 'Home', href: '/panel', inertia: true, ikon: 'home' },
    {
        kumpulan: 'Pelajar',
        anak: [
            { label: 'Pendaftaran', href: '/panel/pendaftaran', inertia: true, ikon: 'daftar', bil: 'daftar' },
            { label: 'Senarai Pelajar', href: '/admin/pelajars', inertia: false, ikon: 'pelajar', bil: 'pelajar' },
            { label: 'Senarai Kelas', href: '/admin/kelas', inertia: false, ikon: 'kelas' },
        ],
    },
    { label: 'Imbas QR', href: '/scan-qr', inertia: false, ikon: 'qr' },
]

const MENU_USER = [
    { label: 'Home', href: '/dashboard', inertia: true, ikon: 'home' },
    { label: 'Bayaran', href: '/user/bayaran', inertia: false, ikon: 'bayar' },
    { label: 'Sejarah', href: '/user/sejarah', inertia: false, ikon: 'sejarah' },
    { label: 'Peperiksaan', href: '/user/peperiksaan', inertia: false, ikon: 'exam' },
]

// Senarai rata (tanpa kumpulan): untuk bottom nav mobile
export const menuRata = (role) => menuUntuk(role).flatMap((m) => m.anak ?? [m])

export const menuUntuk = (role) => (['admin', 'superadmin'].includes(role) ? MENU_STAF : MENU_USER)

export const LABEL_ROLE = { superadmin: 'Superadmin', admin: 'Admin', user: 'Ibu bapa' }
