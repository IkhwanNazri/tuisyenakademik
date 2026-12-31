<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ujians', function (Blueprint $table) {
            $table->id();
            $table->string('kelas');
            $table->string('nama', 80);
            $table->string('subjek', 60);
            $table->date('tarikh');
            $table->string('masa', 40)->nullable();
            $table->string('nota', 200)->nullable();
            $table->timestamps();
            $table->index(['kelas', 'tarikh']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ujians');
    }
};
