<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Dulu yuran bulanan disimpan sebagai "Januari" sahaja, tanpa tahun.
 * Tanpa lajur ini, bayaran Januari 2026 akan dikira untuk Januari 2027 juga.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedSmallInteger('tahun')->nullable()->after('bulan');
        });

        // Rekod lama: ambil tahun daripada tarikh bayaran
        $rekodLama = DB::table('transactions')->where('type', 'monthly')->get(['id', 'tarikh', 'created_at']);

        foreach ($rekodLama as $rekod) {
            $tarikh = $rekod->tarikh ?? $rekod->created_at;

            if ($tarikh) {
                DB::table('transactions')->where('id', $rekod->id)->update(['tahun' => (int) substr($tarikh, 0, 4)]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('tahun');
        });
    }
};
