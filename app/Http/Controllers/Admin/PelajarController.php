<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Pelajar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** CRUD senarai pelajar. */
class PelajarController extends Controller
{
    public function index(Request $request): Response
    {
        $cari = trim((string) $request->query('cari', ''));

        $senarai = Pelajar::query()
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('kelas', 'like', "%{$cari}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Pelajar $p) => $p->only(['id', 'nama', 'kelas', 'kelas_id', 'darjah']));

        return Inertia::render('Pelajar/Index', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari],
            'jumlah' => [
                'semua' => Pelajar::count(),
                'tiadaKelas' => Pelajar::whereNull('kelas_id')->count(),
            ],
            'senaraiKelas' => Kelas::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Pelajar::create($this->sahkan($request));

        return back()->with('success', 'Pelajar ditambah.');
    }

    public function update(Request $request, Pelajar $pelajar): RedirectResponse
    {
        $pelajar->update($this->sahkan($request));

        return back()->with('success', 'Pelajar dikemas kini.');
    }

    public function destroy(Pelajar $pelajar): RedirectResponse
    {
        $pelajar->delete();

        return back()->with('success', 'Pelajar dipadam.');
    }

    private function sahkan(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'darjah' => ['nullable', 'string', 'max:50'],
        ]);

        // Nama kelas turut disimpan kerana dashboard ibu bapa membacanya
        $data['kelas'] = Kelas::find($data['kelas_id'])->nama;

        return $data;
    }
}
