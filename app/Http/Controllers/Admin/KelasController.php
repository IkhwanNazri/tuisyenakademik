<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** CRUD senarai kelas. */
class KelasController extends Controller
{
    public function index(Request $request): Response
    {
        $cari = trim((string) $request->query('cari', ''));

        $senarai = Kelas::query()
            ->with('guru:id,nama')
            ->withCount('pelajars')
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('tingkatan', 'like', "%{$cari}%")))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Kelas $k) => [
                ...$k->only(['id', 'nama', 'tingkatan', 'harga_pendaftaran', 'yuran_bulanan', 'guru_id']),
                'guru' => $k->guru?->nama,
                'bil_pelajar' => $k->pelajars_count,
            ]);

        return Inertia::render('Kelas/Index', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari],
            'jumlah' => [
                'semua' => Kelas::count(),
                'tiadaGuru' => Kelas::whereNull('guru_id')->count(),
            ],
            'senaraiGuru' => Guru::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Kelas::create($this->sahkan($request));

        return back()->with('success', 'Kelas ditambah.');
    }

    public function update(Request $request, Kelas $kelas): RedirectResponse
    {
        $kelas->update($this->sahkan($request));

        // Nama kelas juga disimpan pada pelajar, jadi mesti ikut berubah
        $kelas->pelajars()->update(['kelas' => $kelas->nama]);

        return back()->with('success', 'Kelas dikemas kini.');
    }

    public function destroy(Kelas $kelas): RedirectResponse
    {
        if ($kelas->pelajars()->exists()) {
            return back()->with('error', 'Kelas ini masih ada pelajar. Pindahkan pelajar dahulu.');
        }

        $kelas->delete();

        return back()->with('success', 'Kelas dipadam.');
    }

    private function sahkan(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tingkatan' => ['nullable', 'string', 'max:255'],
            'harga_pendaftaran' => ['required', 'numeric', 'min:0'],
            'yuran_bulanan' => ['required', 'numeric', 'min:0'],
            'guru_id' => ['nullable', 'exists:gurus,id'],
        ]);
    }
}
