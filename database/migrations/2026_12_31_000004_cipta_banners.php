<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('label', 40)->nullable();   // pil kecil, contoh: Pendaftaran dibuka
            $table->string('tajuk', 80);
            $table->string('teks', 120)->nullable();
            $table->string('pautan')->nullable();
            $table->string('gambar')->nullable();      // kosong = guna lukisan buku
            $table->boolean('aktif')->default(true);
            $table->unsignedSmallInteger('susunan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
