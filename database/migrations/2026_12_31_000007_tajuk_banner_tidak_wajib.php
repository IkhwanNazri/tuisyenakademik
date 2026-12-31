<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Banner boleh gambar sahaja, jika tulisan sudah ada dalam gambar. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', fn (Blueprint $table) => $table->string('tajuk', 80)->nullable()->change());
    }

    public function down(): void
    {
        Schema::table('banners', fn (Blueprint $table) => $table->string('tajuk', 80)->nullable(false)->change());
    }
};
