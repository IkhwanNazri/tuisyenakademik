<?php

namespace App\Http\Controllers;

use App\Models\Daftar;
use App\Services\YuranBulanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Ibu bapa tetapkan anak mana nombor 1, 2, 3... */
class SusunanAnakController extends Controller
{
    public function __invoke(Request $request, YuranBulanan $yuran): RedirectResponse
    {
        $data = $request->validate([
            'susunan' => ['required', 'array'],
            'susunan.*' => ['integer', 'distinct'],
        ]);

        $anakSendiri = $yuran->senaraiAnak($request->user())->pluck('daftar_id');

        // Senarai mesti lengkap dan semuanya anak dalam akaun ini
        abort_unless($anakSendiri->sort()->values()->all() === collect($data['susunan'])->sort()->values()->all(), 403);

        DB::transaction(function () use ($data) {
            foreach ($data['susunan'] as $indeks => $daftarId) {
                Daftar::whereKey($daftarId)->toBase()->update(['susunan' => $indeks + 1]);
            }
        });

        return back();
    }
}
