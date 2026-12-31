<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Senarai Kelas admin kosong walaupun borang pendaftaran sudah ada kelas (config/pakej.php).
 * Masukkan kelas yang belum ada, kemudian sambungkan pelajar yang belum terikat kepada kelasnya.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (config('pakej.kelas') as $kelas) {
            if (DB::table('kelas')->where('nama', $kelas['nama'])->exists()) {
                continue;
            }

            DB::table('kelas')->insert([
                'nama' => $kelas['nama'],
                'harga_pendaftaran' => $kelas['pendaftaran'],
                'yuran_bulanan' => $kelas['yuran'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach (DB::table('kelas')->pluck('id', 'nama') as $nama => $id) {
            DB::table('pelajars')->where('kelas', $nama)->whereNull('kelas_id')->update(['kelas_id' => $id]);
        }
    }

    public function down(): void
    {
        // Data sahaja. Tidak dipadam kerana admin mungkin sudah mengubahnya.
    }
};
