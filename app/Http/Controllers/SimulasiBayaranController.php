<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\SimulasiBayaran;
use Illuminate\Http\Request;
use Inertia\Inertia;

/** Page bayaran palsu untuk test di laptop. Rujuk App\Services\SimulasiBayaran. */
class SimulasiBayaranController extends Controller
{
    public function papar(string $kodBil)
    {
        $transaksi = $this->cari($kodBil);

        return Inertia::render('Simulasi/Bayaran', [
            'kodBil' => $kodBil,
            'jumlah' => (float) $transaksi->jumlah,
            'keterangan' => $transaksi->keterangan(),
            'pelajar' => $transaksi->daftar?->student_name,
        ]);
    }

    public function selesai(Request $request, string $kodBil)
    {
        $this->cari($kodBil);

        $data = $request->validate(['berjaya' => ['required', 'boolean']]);

        if ($data['berjaya']) {
            SimulasiBayaran::tandaBerjaya($kodBil);
        }

        // Ikut laluan callback sebenar, supaya kod yang sama diuji
        return Inertia::location(route('toyyibpay.callback', [
            'status_id' => $data['berjaya'] ? 1 : 3,
            'billcode' => $kodBil,
        ]));
    }

    private function cari(string $kodBil): Transaction
    {
        abort_unless(SimulasiBayaran::aktif() && str_starts_with($kodBil, SimulasiBayaran::AWALAN), 404);

        return Transaction::with('daftar')->where('bill_code', $kodBil)->where('status', 'pending')->firstOrFail();
    }
}
