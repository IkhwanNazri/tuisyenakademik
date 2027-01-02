<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Pelajar;
use App\Models\PeringatanKelas;
use App\Services\HantarPeringatan;
use App\Services\KelasAkanDatang;
use App\Services\YuranBulanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

/** CRUD senarai kelas. */
class KelasController extends Controller
{
    public function index(Request $request, YuranBulanan $yuran, KelasAkanDatang $akanDatang): Response
    {
        // Pendaftaran yang yuran bulan ini masih berbaki
        $berbaki = $yuran->semuaBulanIni()->where('baki', '>', 0)->pluck('daftar_id')->flip();

        $cari = trim((string) $request->query('cari', ''));

        $semuaGuru = Guru::orderBy('nama')->get(['nama', 'kelas']);

        $senarai = Kelas::query()
            ->with(['pelajars' => fn ($q) => $q->with('daftar:id,guardian_first_name,guardian_mobile,kelas,harga_kelas')->orderBy('nama')])
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('tingkatan', 'like', "%{$cari}%")))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Kelas $k) => [
                ...$k->only(['id', 'nama', 'tingkatan', 'harga_pendaftaran', 'yuran_bulanan']),
                'guru' => $semuaGuru->filter(fn (Guru $g) => in_array($k->nama, $g->kelas ?? [], true))->pluck('nama')->implode(', ') ?: null,
                'akanDatang' => ($tarikh = $akanDatang->untuk($k->nama)['tarikh'] ?? null)
                    ? Carbon::parse($tarikh)->locale('ms')->translatedFormat('l, j F') : null,
                'pelajar' => $k->pelajars->map(fn (Pelajar $p) => [
                    'id' => $p->id,
                    'nama' => $p->nama,
                    'penjaga' => $p->daftar?->guardian_first_name,
                    'telefon' => $p->daftar?->guardian_mobile,
                    'jenis' => $p->daftar?->jenisPelajar(),
                    'belumBayar' => $berbaki->has($p->daftar_id),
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

    /** Peringatan jadual: kelas seterusnya ikut jadual, kepada ibu bapa kelas itu. Tekan semula tidak hantar dua kali. */
    public function ingatkan(Kelas $kelas, KelasAkanDatang $akanDatang, HantarPeringatan $penghantar): RedirectResponse
    {
        // Admin baru buat peringatan untuk kelas ini tetapi belum hantar: itu yang dihantar
        $peringatan = PeringatanKelas::where('kelas', $kelas->nama)
            ->whereDate('tarikh', '>=', today())
            ->whereNull('dihantar_pada')
            ->where(fn ($q) => $q->whereNull('hantar_pada')->orWhere('hantar_pada', '<=', now()))
            ->latest('id')->get()->first->masaLengkap();
        $seterusnya = $peringatan ? ['tarikh' => $peringatan->tarikh->toDateString()] : $akanDatang->untuk($kelas->nama);

        if (! $seterusnya) {
            return back()->with('error', 'Kelas ini tiada jadual. Buat peringatan di halaman Peringatan.');
        }

        $pakej = collect(config('pakej.kelas'))->firstWhere('nama', $kelas->nama);
        $tarikh = Carbon::parse($seterusnya['tarikh']);

        // Admin sudah buat peringatan untuk tarikh itu: guna yang sama
        $peringatan ??= PeringatanKelas::where('kelas', $kelas->nama)->whereDate('tarikh', $tarikh)->latest('id')->first()
            ?? PeringatanKelas::create([
                'kelas' => $kelas->nama,
                'tarikh' => $tarikh->toDateString(),
                'topik' => implode(', ', $pakej['jadual'][$tarikh->locale('ms')->translatedFormat('l')] ?? [$pakej['subjek']]),
                'masa' => $pakej['masa'],
            ]);

        PeringatanKelas::withoutTimestamps(fn () => $peringatan->update(['dihantar_pada' => now()]));
        $bil = $penghantar->kelas($peringatan);

        return back()->with('success', $bil > 0
            ? "Peringatan kelas {$peringatan->tarikhPenuh()}: {$bil} mesej sedang dihantar."
            : "Alert kelas {$peringatan->tarikhPenuh()} sudah keluar. Tiada mesej baru untuk dihantar.");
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
