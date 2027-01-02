<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daftars', function (Blueprint $table) {
            $table->date('berhenti_pada')->nullable(); // bulan ini = bulan terakhir yang ditagih
        });
    }

    public function down(): void
    {
        Schema::table('daftars', function (Blueprint $table) {
            $table->dropColumn('berhenti_pada');
        });
    }
};
