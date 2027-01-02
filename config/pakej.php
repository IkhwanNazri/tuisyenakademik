<?php

/*
 * Pakej kelas pada borang pendaftaran awam (/daftar).
 * Ubah harga atau jadual di sini sahaja: paparan dan bil Toyyibpay kedua-duanya baca fail ini.
 *
 * Yuran bulanan seterusnya ikut Senarai Kelas admin (/panel/kelas). Ubah di sana juga jika yuran berubah.
 *
 * jumlah = bayaran pertama pelajar baru (pendaftaran + modul + yuran bulan pertama)
 * jadual = subjek ikut hari. Mesti sama dengan senarai hari.
 * masa_wasap, nota_yuran = tulisan pada info WhatsApp sahaja
 * harga_subjek = yuran ikut bilangan subjek dipilih (1 atau lebih), bukan satu harga untuk semua
 * tahap = kelas gabungan: ibu bapa pilih Tahun/Tingkatan anak (dipaparkan pada resit)
 * pilih_subjek = bilangan subjek yang ibu bapa pilih daripada jadual. Tiada = ambil semua subjek.
 */
return [
    'sesi' => 2027,

    /*
     * false = semua pelajar ambil semua subjek dalam kelas, tiada pilihan pada borang.
     * true = ibu bapa pilih subjek yang anak nak sahaja. Harga kelas tidak berubah.
     */
    'pilih_bebas' => false,

    /*
     * Kad ujian bayaran pada borang /daftar. Duit sebenar, tetapi kecil.
     * Hanya keluar melalui link daripada admin (/panel/pendaftaran), tidak pernah pada borang awam.
     */
    'ujian' => [
        'aktif' => false, // true = admin boleh hantar link ujian RM1 semula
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
            'hari' => ['Sabtu'], 'masa' => '8.30am - 10.30am', 'masa_wasap' => '8.30-10.30 pagi',
            'jadual' => ['Sabtu' => ['Bahasa Melayu']],
        ],
        [
            'nama' => 'Tahun 3 & 4',
            'tahap' => ['Tahun 3', 'Tahun 4'],
            'subjek' => 'Bahasa Melayu, Bahasa Inggeris, Matematik dan Sains',
            'pendaftaran' => 30, 'modul' => 100, 'yuran' => 100, 'jumlah' => 230,
            'hari' => ['Isnin', 'Selasa'], 'masa' => '8.00pm - 10.00pm', 'masa_wasap' => '8-10 malam',
            'jadual' => ['Isnin' => ['Bahasa Melayu', 'Matematik'], 'Selasa' => ['Bahasa Inggeris', 'Sains']],
        ],
        [
            'nama' => 'Tahun 5 & 6',
            'tahap' => ['Tahun 5', 'Tahun 6'],
            'subjek' => 'Bahasa Melayu, Bahasa Inggeris, Matematik dan Sains',
            'pendaftaran' => 30, 'modul' => 100, 'yuran' => 120, 'jumlah' => 250,
            'hari' => ['Khamis', 'Jumaat'], 'masa' => '8.00pm - 10.00pm', 'masa_wasap' => '8-10 malam',
            'jadual' => ['Khamis' => ['Bahasa Inggeris', 'Sains'], 'Jumaat' => ['Bahasa Melayu', 'Matematik']],
        ],
        [
            'nama' => 'Tingkatan 1', 'nota_yuran' => '2 subjek',
            'subjek' => 'Bahasa Inggeris dan Matematik',
            'pendaftaran' => 30, 'modul' => 80, 'yuran' => 80, 'jumlah' => 190,
            'hari' => ['Sabtu'], 'masa' => '8.30am - 10.30am', 'masa_wasap' => '8.30-10.30 pagi',
            'jadual' => ['Sabtu' => ['Bahasa Inggeris', 'Matematik']],
        ],
        [
            'nama' => 'Tingkatan 2 & 3',
            'tahap' => ['Tingkatan 2', 'Tingkatan 3'], 'nota_yuran' => '2 subjek',
            'subjek' => 'Bahasa Inggeris dan Matematik',
            'pendaftaran' => 30, 'modul' => 80, 'yuran' => 80, 'jumlah' => 190,
            'hari' => ['Sabtu'], 'masa' => '10.30am - 12.30pm', 'masa_wasap' => '10.30 pagi - 12.30 tengah hari',
            'jadual' => ['Sabtu' => ['Bahasa Inggeris', 'Matematik']],
        ],
        [
            'nama' => 'Tingkatan 4 & 5',
            'subjek' => 'Bahasa Melayu, Bahasa Inggeris, Matematik dan Sejarah',
            // Bayar ikut subjek dipilih. yuran = RM satu subjek sebulan, jumlah = bayaran pertama untuk 1 subjek
            'pendaftaran' => 30, 'modul' => 100, 'yuran' => 50, 'jumlah' => 180, 'harga_subjek' => 50,
            'hari' => ['Rabu', 'Sabtu'], 'masa' => '8.00pm - 10.00pm', 'masa_wasap' => '8-10 malam',
            'jadual' => ['Rabu' => ['Sejarah', 'Bahasa Inggeris'], 'Sabtu' => ['Matematik', 'Bahasa Melayu']],
            // Susunan waktu berbeza bagi Tingkatan 4 dan 5. Ikut susunan `slot`.
            'slot' => ['8 - 9 malam', '9 - 10 malam'],
            'ikut_tingkatan' => [
                'Tingkatan 4' => ['Rabu' => ['Bahasa Inggeris', 'Sejarah'], 'Sabtu' => ['Bahasa Melayu', 'Matematik']],
                'Tingkatan 5' => ['Rabu' => ['Sejarah', 'Bahasa Inggeris'], 'Sabtu' => ['Matematik', 'Bahasa Melayu']],
            ],
        ],
    ],
];
