<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Tingkatan 4 & 5 kini dibayar ikut subjek: yuran dalam Senarai Kelas = harga satu subjek. */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('kelas')->where('nama', 'Tingkatan 4 & 5')->where('yuran_bulanan', 100)->update(['yuran_bulanan' => 50]);
    }

    public function down(): void
    {
        DB::table('kelas')->where('nama', 'Tingkatan 4 & 5')->where('yuran_bulanan', 50)->update(['yuran_bulanan' => 100]);
    }
};
