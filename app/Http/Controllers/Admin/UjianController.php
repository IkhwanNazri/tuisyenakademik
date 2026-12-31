<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Ujian;
use App\Services\JulatMasa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/** CRUD jadual ujian. Keluar sebagai "Ujian akan datang" di page Ujian ibu bapa. */
class UjianController extends Controller
{
    public function index(Request $request): Response
    {
        $cari = trim((string) $request->query('cari', ''));

        $senarai = Ujian::query()
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('subjek', 'like', "%{$cari}%")
                ->orWhere('kelas', 'like', "%{$cari}%")))
            ->orderByDesc('tarikh')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Ujian $u) => [
                ...$u->only(['id', 'kelas', 'nama', 'subjek', 'masa', 'nota']),
                ...JulatMasa::medan($u->masa),
                'tarikh' => $u->tarikh->toDateString(),
            ]);

        return Inertia::render('Ujian/Urus', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari],
            'jumlah' => [
                'semua' => Ujian::count(),
                'akanDatang' => Ujian::whereDate('tarikh', '>=', now())->count(),
            ],
            'senaraiKelas' => Kelas::semuaNama(),
            'senaraiSubjek' => MarkahController::SUBJEK,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Ujian::create($this->sahkan($request));

        return back()->with('success', 'Ujian ditambah.');
    }

    public function update(Request $request, Ujian $ujian): RedirectResponse
    {
        $ujian->update($this->sahkan($request));

        return back()->with('success', 'Ujian dikemas kini.');
    }

    public function destroy(Ujian $ujian): RedirectResponse
    {
        $ujian->delete();

        return back()->with('success', 'Ujian dipadam.');
    }

    private function sahkan(Request $request): array
    {
        $data = $request->validate([
            'kelas' => ['required', Rule::in(Kelas::semuaNama())],
            'nama' => ['required', 'string', 'max:80'],
            'subjek' => ['required', Rule::in(MarkahController::SUBJEK)],
            'tarikh' => ['required', 'date'],
            'nota' => ['nullable', 'string', 'max:200'],
            ...JulatMasa::PERATURAN,
        ], JulatMasa::MESEJ);

        return [
            ...Arr::except($data, ['mula', 'tamat']),
            'masa' => JulatMasa::teks($data['mula'] ?? null, $data['tamat'] ?? null),
        ];
    }
}
