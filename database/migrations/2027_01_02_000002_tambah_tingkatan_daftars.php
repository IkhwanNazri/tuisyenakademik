<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daftars', function (Blueprint $table) {
            $table->string('tingkatan', 20)->nullable(); // kelas gabungan sahaja: "Tingkatan 4" atau "Tingkatan 5"
        });
    }

    public function down(): void
    {
        Schema::table('daftars', function (Blueprint $table) {
            $table->dropColumn('tingkatan');
        });
    }
};
