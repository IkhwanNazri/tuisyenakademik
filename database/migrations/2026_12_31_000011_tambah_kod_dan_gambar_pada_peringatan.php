<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peringatan_kelas', function (Blueprint $table) {
            $table->string('kod', 12)->nullable()->unique(); // link WhatsApp: /kelas/{kod}
            $table->string('gambar')->nullable(); // null = banner dilukis sistem
        });

        foreach (DB::table('peringatan_kelas')->pluck('id') as $id) {
            DB::table('peringatan_kelas')->where('id', $id)->update(['kod' => Str::random(10)]);
        }
    }

    public function down(): void
    {
        Schema::table('peringatan_kelas', function (Blueprint $table) {
            $table->dropUnique(['kod']);
            $table->dropColumn(['kod', 'gambar']);
        });
    }
};
