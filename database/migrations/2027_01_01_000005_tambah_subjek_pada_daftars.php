<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Tingkatan 4 & 5: ibu bapa pilih 2 subjek. Contoh: "Matematik, Sejarah". Kelas lain: null. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daftars', fn (Blueprint $table) => $table->string('subjek')->nullable());
    }

    public function down(): void
    {
        Schema::table('daftars', fn (Blueprint $table) => $table->dropColumn('subjek'));
    }
};
