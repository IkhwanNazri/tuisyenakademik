<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peringatan_kelas', function (Blueprint $table) {
            $table->dateTime('hantar_pada')->nullable(); // dijadualkan admin; null = tekan Hantar sendiri
        });
    }

    public function down(): void
    {
        Schema::table('peringatan_kelas', function (Blueprint $table) {
            $table->dropColumn('hantar_pada');
        });
    }
};
