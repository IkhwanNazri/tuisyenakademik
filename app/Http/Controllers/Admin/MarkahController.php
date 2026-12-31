<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Markah;
use App\Models\Pelajar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/** CRUD markah ujian. Page Prestasi ibu bapa dikira daripada sini. */
class MarkahController extends Controller
{
    private const SUBJEK = ['Bahasa Melayu', 'Bahasa Inggeris', 'Matematik', 'Sains', 'Sejarah'];

    public function index(Request $request): Response
    {
        $cari = trim((string) $request->query('cari', ''));

        $senarai = Markah::with('pelajar:id,nama,kelas')
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('subjek', 'like', "%{$cari}%")
                ->orWhere('ujian', 'like', "%{$cari}%")
                ->orWhereHas('pelajar', fn ($q) => $q->where('nama', 'like', "%{$cari}%"))))
            ->orderByDesc('tarikh')
            ->latest('id')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Markah $m) => [
                ...$m->only(['id', 'pelajar_id', 'subjek', 'ujian', 'markah']),
                'tarikh' => $m->tarikh->toDateString(),
                'nama' => $m->pelajar?->nama,
                'kelas' => $m->pelajar?->kelas,
            ]);

        return Inertia::render('Markah/Index', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari],
            'jumlah' => ['semua' => Markah::count(), 'purata' => (int) round((float) Markah::avg('markah'))],
            'senaraiPelajar' => Pelajar::orderBy('nama')->get(['id', 'nama']),
            'senaraiSubjek' => self::SUBJEK,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Markah::create($this->sahkan($request));

        return back()->with('success', 'Markah ditambah.');
    }

    public function update(Request $request, Markah $markah): RedirectResponse
    {
        $markah->update($this->sahkan($request, $markah));

        return back()->with('success', 'Markah dikemas kini.');
    }

    public function destroy(Markah $markah): RedirectResponse
    {
        $markah->delete();

        return back()->with('success', 'Markah dipadam.');
    }

    private function sahkan(Request $request, ?Markah $markah = null): array
    {
        return $request->validate([
            'pelajar_id' => ['required', 'exists:pelajars,id'],
            'subjek' => ['required', Rule::in(self::SUBJEK)],
            'ujian' => [
                'required', 'string', 'max:80',
                Rule::unique('markahs')->ignore($markah)
                    ->where('pelajar_id', $request->pelajar_id)
                    ->where('subjek', $request->subjek),
            ],
            'markah' => ['required', 'integer', 'between:0,100'],
            'tarikh' => ['required', 'date'],
        ], ['ujian.unique' => 'Markah ujian ini sudah ada. Edit rekod yang lama.', 'markah.between' => 'Markah mesti antara 0 dan 100.']);
    }
}
