<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Login guna No. IC sendiri. MyKid anak tidak lagi wajib. */
return new class extends Migration
{
    public function up(): void
    {
        // Akaun lama belum ada IC: kekal login dengan email sehingga diisi di Profil
        Schema::table('users', fn (Blueprint $table) => $table->string('ic', 12)->nullable()->unique());

        Schema::table('daftars', function (Blueprint $table) {
            $table->string('guardian_ic', 12)->nullable();
            $table->string('mykid')->nullable()->change();
        });
    }

    public function down(): void
    {
        // mykid dibiarkan nullable: baris tanpa MyKid tidak boleh ditukar balik
        Schema::table('daftars', fn (Blueprint $table) => $table->dropColumn('guardian_ic'));

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['ic']);
            $table->dropColumn('ic');
        });
    }
};
