<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Satu kelas boleh ada beberapa guru (ikut subjek), jadi senarai kelas disimpan pada guru. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            $table->json('kelas')->nullable()->after('subjek');
        });

        // Guru yang sudah dipilih dalam Senarai Kelas dibawa masuk
        $kelasIkutGuru = DB::table('kelas')->whereNotNull('guru_id')->get()->groupBy('guru_id');

        foreach ($kelasIkutGuru as $guruId => $kelas) {
            DB::table('gurus')->where('id', $guruId)->update(['kelas' => json_encode($kelas->pluck('nama')->all())]);
        }
    }

    public function down(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            $table->dropColumn('kelas');
        });
    }
};
