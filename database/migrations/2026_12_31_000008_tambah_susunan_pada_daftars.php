<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Kedudukan anak dalam akaun ibu bapa: 1, 2, 3... Kosong = ikut siapa daftar dahulu. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daftars', fn (Blueprint $table) => $table->unsignedTinyInteger('susunan')->nullable());
    }

    public function down(): void
    {
        Schema::table('daftars', fn (Blueprint $table) => $table->dropColumn('susunan'));
    }
};
