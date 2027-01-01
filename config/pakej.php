<?php

/*
 * Pakej kelas pada borang pendaftaran awam (/daftar).
 * Ubah harga atau jadual di sini sahaja: paparan dan bil Toyyibpay kedua-duanya baca fail ini.
 *
 * Yuran bulanan seterusnya ikut Senarai Kelas admin (/panel/kelas). Ubah di sana juga jika yuran berubah.
 *
 * jumlah = bayaran pertama pelajar baru (pendaftaran + modul + yuran bulan pertama)
 * jadual = subjek ikut hari. Mesti sama dengan senarai hari.
 * pilih_subjek = bilangan subjek yang ibu bapa pilih daripada jadual. Tiada = ambil semua subjek.
 */
return [
    'sesi' => 2027,

    /*
     * Kad ujian bayaran pada borang /daftar. Duit sebenar, tetapi kecil.
     * Hanya keluar melalui link daripada admin (/panel/pendaftaran), tidak pernah pada borang awam.
     */
    'ujian' => [
        'nama' => 'Kelas Ujian',
        'subjek' => 'Ujian bayaran sahaja',
        'pendaftaran' => 0, 'modul' => 0, 'yuran' => 1, 'jumlah' => 1,
        'hari' => [], 'masa' => 'Ujian bayaran sahaja',
    ],

    'kelas' => [
        [
            'nama' => 'Kelas Membaca',
            'subjek' => 'Bahasa Melayu',
            'pendaftaran' => 30, 'modul' => 70, 'yuran' => 80, 'jumlah' => 180,
            'hari' => ['Sabtu'], 'masa' => '8.30am - 10.30am',
            'jadual' => ['Sabtu' => ['Bahasa Melayu']],
        ],
        [
            'nama' => 'Tahun 3 & 4',
            'subjek' => 'Bahasa Melayu, Bahasa Inggeris, Matematik dan Sains',
            'pendaftaran' => 30, 'modul' => 100, 'yuran' => 100, 'jumlah' => 230,
            'hari' => ['Isnin', 'Selasa'], 'masa' => '8.00pm - 10.00pm',
            'jadual' => ['Isnin' => ['Bahasa Melayu', 'Matematik'], 'Selasa' => ['Bahasa Inggeris', 'Sains']],
        ],
        [
            'nama' => 'Tahun 5 & 6',
            'subjek' => 'Bahasa Melayu, Bahasa Inggeris, Matematik dan Sains',
            'pendaftaran' => 30, 'modul' => 100, 'yuran' => 120, 'jumlah' => 250,
            'hari' => ['Khamis', 'Jumaat'], 'masa' => '8.00pm - 10.00pm',
            'jadual' => ['Khamis' => ['Bahasa Inggeris', 'Sains'], 'Jumaat' => ['Bahasa Melayu', 'Matematik']],
        ],
        [
            'nama' => 'Tingkatan 1',
            'subjek' => 'Bahasa Inggeris dan Matematik',
            'pendaftaran' => 30, 'modul' => 80, 'yuran' => 80, 'jumlah' => 190,
            'hari' => ['Sabtu'], 'masa' => '8.30am - 10.30am',
            'jadual' => ['Sabtu' => ['Bahasa Inggeris', 'Matematik']],
        ],
        [
            'nama' => 'Tingkatan 2 & 3',
            'subjek' => 'Bahasa Inggeris dan Matematik',
            'pendaftaran' => 30, 'modul' => 80, 'yuran' => 80, 'jumlah' => 190,
            'hari' => ['Sabtu'], 'masa' => '10.30am - 12.30pm',
            'jadual' => ['Sabtu' => ['Bahasa Inggeris', 'Matematik']],
        ],
        [
            'nama' => 'Tingkatan 4 & 5',
            'subjek' => 'Bahasa Melayu, Bahasa Inggeris, Matematik dan Sejarah',
            'pendaftaran' => 30, 'modul' => 100, 'yuran' => 100, 'jumlah' => 230,
            'hari' => ['Rabu', 'Sabtu'], 'masa' => '8.00pm - 10.00pm',
            'jadual' => ['Rabu' => ['Sejarah', 'Bahasa Inggeris'], 'Sabtu' => ['Matematik', 'Bahasa Melayu']],
            'pilih_subjek' => 2,
        ],
    ],
];
