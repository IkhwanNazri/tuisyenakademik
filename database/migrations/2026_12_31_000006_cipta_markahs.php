<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('markahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelajar_id')->constrained()->cascadeOnDelete();
            $table->string('subjek', 60);
            $table->string('ujian', 80);
            $table->unsignedTinyInteger('markah'); // 0 - 100
            $table->date('tarikh');
            $table->timestamps();
            $table->unique(['pelajar_id', 'subjek', 'ujian']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('markahs');
    }
};
