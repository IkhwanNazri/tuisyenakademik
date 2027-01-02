<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kehadiran;
use App\Models\Pelajar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** CRUD kehadiran dan imbasan QR. */
class KehadiranController extends Controller
{
    public function index(Request $request): Response
    {
        $cari = trim((string) $request->query('cari', ''));
        $status = $request->query('status', 'semua');
        $hariIni = now()->toDateString();

        $senarai = Kehadiran::query()
            ->with('pelajar:id,nama,kelas')
            ->when($cari !== '', fn ($q) => $q->whereHas('pelajar', fn ($q) => $q
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('kelas', 'like', "%{$cari}%")))
            ->when($status === 'hari-ini', fn ($q) => $q->whereDate('tarikh', $hariIni))
            ->orderByDesc('tarikh')
            ->orderByDesc('masa')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Kehadiran $k) => [
                'id' => $k->id,
                'pelajar_id' => $k->pelajar_id,
                'nama' => $k->pelajar?->nama,
                'kelas' => $k->pelajar?->kelas,
                'tarikh' => substr($k->tarikh, 0, 10),
                'masa' => substr($k->masa, 0, 5),
            ]);

        return Inertia::render('Kehadiran/Index', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari, 'status' => $status],
            'jumlah' => [
                'semua' => Kehadiran::count(),
                'hariIni' => Kehadiran::whereDate('tarikh', $hariIni)->count(),
            ],
            'senaraiPelajar' => Pelajar::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Kehadiran::create($this->sahkan($request));

        return back()->with('success', 'Kehadiran ditambah.');
    }

    public function update(Request $request, Kehadiran $kehadiran): RedirectResponse
    {
        $kehadiran->update($this->sahkan($request));

        return back()->with('success', 'Kehadiran dikemas kini.');
    }

    public function destroy(Kehadiran $kehadiran): RedirectResponse
    {
        $kehadiran->delete();

        return back()->with('success', 'Kehadiran dipadam.');
    }

    /** Halaman kamera untuk imbas QR. */
    public function imbas(): Response
    {
        return Inertia::render('Kehadiran/Imbas', ['guru' => auth()->user()->isGuru()]);
    }

    /** Terima ID pelajar daripada QR. Sekali sehari sahaja bagi setiap pelajar. Guru: kelas sendiri sahaja. */
    public function rekodImbasan(Request $request): JsonResponse
    {
        $pelajar = Pelajar::find($request->input('id'));

        if (! $pelajar) {
            return response()->json(['error' => 'Pelajar tidak dijumpai.'], 404);
        }

        $guru = $request->user();
        if ($guru->isGuru() && ! in_array($pelajar->kelas, $guru->kelasDiajar(), true)) {
            return response()->json(['error' => 'Pelajar ini bukan dalam kelas anda.'], 403);
        }

        if (! Pelajar::aktif()->whereKey($pelajar->id)->exists()) {
            return response()->json(['error' => "{$pelajar->nama} sudah berhenti. Sila rujuk admin."], 403);
        }

        $kehadiran = Kehadiran::firstOrCreate(
            ['pelajar_id' => $pelajar->id, 'tarikh' => now()->toDateString()],
            ['masa' => now()->toTimeString()],
        );

        return response()->json([
            'nama' => $pelajar->nama,
            'kelas' => $pelajar->kelas,
            'masa' => substr($kehadiran->masa, 0, 5),
            'sudahAda' => ! $kehadiran->wasRecentlyCreated,
        ]);
    }

    private function sahkan(Request $request): array
    {
        return $request->validate([
            'pelajar_id' => ['required', 'exists:pelajars,id'],
            'tarikh' => ['required', 'date'],
            'masa' => ['required', 'date_format:H:i'],
        ]);
    }
}
