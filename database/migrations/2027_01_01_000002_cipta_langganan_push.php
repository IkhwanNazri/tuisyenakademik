<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Telefon ibu bapa yang menghidupkan notification. Seorang boleh ada beberapa telefon. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('langganan_push', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('endpoint');
            $table->char('cop', 64)->unique(); // sha256 endpoint: satu telefon, satu baris
            $table->string('p256dh');
            $table->string('auth');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('langganan_push');
    }
};
