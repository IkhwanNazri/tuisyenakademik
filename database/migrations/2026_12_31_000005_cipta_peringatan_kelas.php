<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peringatan_kelas', function (Blueprint $table) {
            $table->id();
            $table->string('kelas');
            $table->string('topik', 120);
            $table->date('tarikh');
            $table->string('masa', 40);
            $table->string('nota', 200)->nullable();
            $table->timestamp('dihantar_pada')->nullable(); // null = ibu bapa belum nampak
            $table->timestamps();
            $table->index(['kelas', 'tarikh']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peringatan_kelas');
    }
};
