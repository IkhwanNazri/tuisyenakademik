<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Borang /daftar menghantar `umur`, tetapi lajurnya tiada.
 * `year_intake` dan `enrollment_start` pula wajib, tetapi tiada dalam borang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daftars', function (Blueprint $table) {
            if (! Schema::hasColumn('daftars', 'umur')) {
                $table->string('umur')->nullable();
            }

            foreach (['year_intake', 'enrollment_start'] as $lajur) {
                if (Schema::hasColumn('daftars', $lajur)) {
                    $table->string($lajur)->nullable()->change();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('daftars', function (Blueprint $table) {
            $table->dropColumn('umur');
        });
    }
};
