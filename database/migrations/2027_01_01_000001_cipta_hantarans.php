<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Rekod setiap email dan WhatsApp peringatan: siapa sudah dapat, siapa gagal. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hantarans', function (Blueprint $table) {
            $table->id();
            $table->string('jenis', 10);    // kelas | yuran
            $table->string('rujukan', 40);  // id peringatan kelas, atau tarikh untuk yuran
            $table->foreignId('daftar_id')->constrained('daftars')->cascadeOnDelete();
            $table->string('saluran', 10);  // emel | wasap
            $table->string('status', 10)->default('menunggu'); // menunggu | dihantar | gagal
            $table->string('ralat')->nullable();
            $table->timestamps();
            $table->unique(['jenis', 'rujukan', 'daftar_id', 'saluran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hantarans');
    }
};
