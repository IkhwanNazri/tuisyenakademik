<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
                    $table->foreignId('exam_question_id')->constrained()->onDelete('cascade');
    $table->text('pertanyaan');
    $table->integer('urutan')->default(1);
    $table->integer('poin')->default(5);
    $table->json('pilihan_jawaban'); // Menyimpan A, B, C, D dalam JSON
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
