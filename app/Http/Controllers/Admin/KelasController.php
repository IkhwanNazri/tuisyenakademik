<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Pelajar;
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

        $semuaGuru = Guru::orderBy('nama')->get(['nama', 'kelas']);

        $senarai = Kelas::query()
            ->with(['pelajars' => fn ($q) => $q->with('daftar:id,guardian_first_name,guardian_mobile')->orderBy('nama')])
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('tingkatan', 'like', "%{$cari}%")))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Kelas $k) => [
                ...$k->only(['id', 'nama', 'tingkatan', 'harga_pendaftaran', 'yuran_bulanan']),
                'guru' => $semuaGuru->filter(fn (Guru $g) => in_array($k->nama, $g->kelas ?? [], true))->pluck('nama')->implode(', ') ?: null,
                'pelajar' => $k->pelajars->map(fn (Pelajar $p) => [
                    'id' => $p->id,
                    'nama' => $p->nama,
                    'penjaga' => $p->daftar?->guardian_first_name,
                    'telefon' => $p->daftar?->guardian_mobile,
                ]),
            ]);

        return Inertia::render('Kelas/Index', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari],
            'jumlah' => [
                'semua' => Kelas::count(),
                'pelajar' => Pelajar::whereNotNull('kelas_id')->count(),
                'tiadaKelas' => Pelajar::whereNull('kelas_id')->count(),
                'tiadaGuru' => Kelas::whereNotIn('nama', $semuaGuru->pluck('kelas')->flatten()->filter()->all())->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $kelas = Kelas::create($this->sahkan($request));

        // Pelajar yang sudah didaftarkan dengan nama kelas ini
        Pelajar::where('kelas', $kelas->nama)->whereNull('kelas_id')->update(['kelas_id' => $kelas->id]);

        return back()->with('success', 'Kelas ditambah.');
    }

    public function update(Request $request, Kelas $kelas): RedirectResponse
    {
        $namaLama = $kelas->nama;
        $kelas->update($this->sahkan($request));

        // Nama kelas juga disimpan pada pelajar dan guru, jadi mesti ikut berubah
        $kelas->pelajars()->update(['kelas' => $kelas->nama]);
        $this->tukarNamaPadaGuru($namaLama, $kelas->nama);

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

    private function tukarNamaPadaGuru(string $lama, string $baru): void
    {
        Guru::all()
            ->filter(fn (Guru $g) => in_array($lama, $g->kelas ?? [], true))
            ->each(fn (Guru $g) => $g->update([
                'kelas' => array_map(fn (string $nama) => $nama === $lama ? $baru : $nama, $g->kelas),
            ]));
    }

    private function sahkan(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tingkatan' => ['nullable', 'string', 'max:255'],
            'harga_pendaftaran' => ['required', 'numeric', 'min:0'],
            'yuran_bulanan' => ['required', 'numeric', 'min:0'],
        ]);
    }
}
