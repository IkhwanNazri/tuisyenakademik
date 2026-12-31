<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Database live dibina lebih awal: beberapa lajur di situ wajib diisi, sedangkan kod menganggapnya boleh kosong
 * (contoh: `umur` bila admin tambah pendaftaran). Hanya lajur yang masih wajib diubah; data tidak disentuh.
 */
return new class extends Migration
{
    private const BOLEH_KOSONG = [
        'daftars' => ['mykid', 'umur', 'susunan', 'guardian_ic'],
        'pelajars' => ['kelas_id', 'daftar_id', 'kelas', 'darjah'],
        'transactions' => ['user_id', 'bulan', 'tahun', 'resit_path', 'tarikh'],
        'gurus' => ['user_id', 'no_tel', 'emel', 'subjek', 'kelas', 'alamat'],
        'kelas' => ['tingkatan', 'guru_id'],
    ];

    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return; // ujian (SQLite) dibina daripada migration, jadi sudah betul
        }

        foreach (self::BOLEH_KOSONG as $jadual => $senarai) {
            foreach (Schema::getColumns($jadual) as $lajur) {
                if ($lajur['nullable'] || ! in_array($lajur['name'], $senarai, true)) {
                    continue;
                }

                $susunan = $lajur['collation'] ? " COLLATE {$lajur['collation']}" : '';
                DB::statement("ALTER TABLE `{$jadual}` MODIFY `{$lajur['name']}` {$lajur['type']}{$susunan} NULL");
            }
        }
    }

    public function down(): void
    {
        // Tidak dibalikkan: baris yang kosong akan menyebabkan lajur wajib gagal
    }
};
