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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('daftar_id');
            $table->string('kelas');
            $table->decimal('jumlah', 8, 2);
            $table->string('bill_code');
            $table->string('status')->default('pending');
            $table->string('harga_kelas');
            $table->timestamp('tarikh')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
