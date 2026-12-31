<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Dulu password disimpan dalam `daftars` tanpa hash.
 * Akaun sudah ada: salinan dibuang. Belum ada akaun: di-hash, supaya masih boleh diguna selepas bayar.
 * Login tidak terjejas, kerana login guna password dalam table `users`.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('daftars')->where('password', '!=', '')->orderBy('id')->select(['id', 'guardian_email', 'password'])
            ->chunkById(100, function ($senarai) {
                foreach ($senarai as $daftar) {
                    $adaAkaun = DB::table('users')->where('email', $daftar->guardian_email)->exists();

                    if (! $adaAkaun && Hash::isHashed($daftar->password)) {
                        continue;
                    }

                    DB::table('daftars')->where('id', $daftar->id)
                        ->update(['password' => $adaAkaun ? '' : Hash::make($daftar->password)]);
                }
            });
    }

    /** Tidak boleh diundur: password asal memang sengaja dibuang. */
    public function down(): void {}
};
