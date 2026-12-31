<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelajar;
use App\Models\PeringatanKelas;
use App\Services\MesejWasap;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Peringatan kelas. "Hantar" = alert di dashboard ibu bapa + WhatsApp terbuka dengan mesej siap.
 */
class PeringatanController extends Controller
{
    public function index(Request $request, MesejWasap $wasap): Response
    {
        $cari = trim((string) $request->query('cari', ''));

        $senarai = PeringatanKelas::query()
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('kelas', 'like', "%{$cari}%")
                ->orWhere('topik', 'like', "%{$cari}%")))
            ->orderByDesc('tarikh')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (PeringatanKelas $p) => [
                ...$p->only(['id', 'kelas', 'topik', 'masa', 'nota']),
                'tarikh' => $p->tarikh->toDateString(),
                'dihantar' => $p->dihantar_pada?->format('d/m/Y H:i'),
                'wasapGroup' => $wasap->peringatanKelas($p),
                'penerima' => $this->penerima($p, $wasap),
            ]);

        return Inertia::render('Peringatan/Index', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari],
            'jumlah' => [
                'semua' => PeringatanKelas::count(),
                'akanDatang' => PeringatanKelas::whereDate('tarikh', '>=', now())->count(),
            ],
            'senaraiKelas' => collect(config('pakej.kelas'))->map(fn (array $k) => ['nama' => $k['nama'], 'masa' => $k['masa']]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        PeringatanKelas::create($this->sahkan($request));

        return back()->with('success', 'Peringatan disimpan. Tekan Hantar untuk maklumkan ibu bapa.');
    }

    public function update(Request $request, PeringatanKelas $peringatan): RedirectResponse
    {
        $peringatan->update($this->sahkan($request));

        return back()->with('success', 'Peringatan dikemas kini.');
    }

    public function destroy(PeringatanKelas $peringatan): RedirectResponse
    {
        $peringatan->delete();

        return back()->with('success', 'Peringatan dipadam.');
    }

    public function hantar(PeringatanKelas $peringatan): RedirectResponse
    {
        $peringatan->update(['dihantar_pada' => now()]);

        return back()->with('success', "Alert {$peringatan->kelas} sudah keluar di dashboard ibu bapa.");
    }

    /** Ibu bapa dalam kelas ini, setiap seorang ada link WhatsApp sendiri. */
    private function penerima(PeringatanKelas $peringatan, MesejWasap $wasap): array
    {
        return Pelajar::with('daftar')
            ->where('kelas', $peringatan->kelas)
            ->orderBy('nama')
            ->get()
            ->filter(fn (Pelajar $p) => filled($p->daftar?->guardian_mobile))
            ->map(fn (Pelajar $p) => [
                'id' => $p->id,
                'pelajar' => $p->nama,
                'penjaga' => $p->daftar->guardian_first_name,
                'wasap' => $wasap->peringatanKelas($peringatan, $p),
            ])
            ->values()
            ->all();
    }

    private function sahkan(Request $request): array
    {
        return $request->validate([
            'kelas' => ['required', Rule::in(array_column(config('pakej.kelas'), 'nama'))],
            'topik' => ['required', 'string', 'max:120'],
            'tarikh' => ['required', 'date'],
            'masa' => ['required', 'string', 'max:40'],
            'nota' => ['nullable', 'string', 'max:200'],
        ]);
    }
}
