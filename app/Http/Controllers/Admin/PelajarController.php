<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hantaran;
use App\Models\Kelas;
use App\Models\Pelajar;
use App\Services\HantarPeringatan;
use App\Services\MesejWasap;
use App\Services\PushAuto;
use App\Services\YuranBulanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** CRUD senarai pelajar. */
class PelajarController extends Controller
{
    public function index(Request $request, YuranBulanan $yuran, MesejWasap $wasap): Response
    {
        $hariIni = Hantaran::with('daftar:id,student_name')->untuk('yuran', HantarPeringatan::rujukanYuran())->get();
        $cari = trim((string) $request->query('cari', ''));

        $senarai = Pelajar::query()
            ->with('daftar')
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('kelas', 'like', "%{$cari}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString()
            ->through(function (Pelajar $p) use ($yuran, $wasap) {
                $status = $p->daftar ? $yuran->semakBulanIni($p->daftar_id) : null;
                $baki = $status['baki'] ?? null; // null = tiada rekod pendaftaran

                return [
                    ...$p->only(['id', 'nama', 'kelas', 'kelas_id', 'darjah', 'daftar_id']),
                    'baki' => $baki,
                    'berhenti' => $p->daftar?->berhenti_pada
                        ? YuranBulanan::BULAN[$p->daftar->berhenti_pada->month - 1].' '.$p->daftar->berhenti_pada->year
                        : null,
                    'wasap' => $baki > 0 ? $wasap->peringatan($p->daftar, $status) : null,
                ];
            });

        return Inertia::render('Pelajar/Index', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari],
            'jumlah' => [
                'semua' => Pelajar::count(),
                'tiadaKelas' => Pelajar::whereNull('kelas_id')->count(),
            ],
            'senaraiKelas' => Kelas::orderBy('nama')->get(['id', 'nama']),
            'yuran' => [
                'belum' => $yuran->semuaBulanIni()->where('baki', '>', 0)->count(),
                'saluran' => HantarPeringatan::saluran(),
                'adaPush' => PushAuto::aktif(),
                'emelUjian' => HantarPeringatan::emelUjian(),
                'hariIni' => $hariIni->map(fn (Hantaran $h) => [
                    ...$h->only(['daftar_id', 'saluran', 'status', 'ralat']),
                    'nama' => $h->daftar->student_name,
                ]),
            ],
        ]);
    }

    /** Peringatan yuran kepada seorang (daftar_id) atau semua yang belum habis bayar. */
    public function ingatkan(Request $request, YuranBulanan $yuran, HantarPeringatan $penghantar): RedirectResponse
    {
        $data = $request->validate(['daftar_id' => ['nullable', 'integer', 'exists:daftars,id']]);

        $status = isset($data['daftar_id'])
            ? collect([$yuran->semakBulanIni($data['daftar_id'])])->filter()
            : $yuran->semuaBulanIni();

        // Tekan pada seorang = memang mahu hantar lagi. Seminit: elak tertekan dua kali. "Semua" kekal sekali sehari
        if (isset($data['daftar_id'])) {
            Hantaran::untuk('yuran', HantarPeringatan::rujukanYuran())
                ->where('daftar_id', $data['daftar_id'])
                ->where('status', Hantaran::DIHANTAR)
                ->where('updated_at', '<=', now()->subMinute())
                ->delete();
        }

        $bil = $penghantar->yuran($status);

        return back()->with('success', $bil > 0 ? "{$bil} peringatan yuran sedang dihantar." : 'Tiada mesej baru. Peringatan baru sahaja dihantar, atau yuran sudah dibayar.');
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

    /** Berhenti: bulan ini bulan terakhir. Aktifkan semula: tagihan bersambung. Rekod dan akaun kekal. */
    public function berhenti(Request $request, Pelajar $pelajar): RedirectResponse
    {
        abort_unless($pelajar->daftar, 404);
        $berhenti = $request->boolean('berhenti');

        $pelajar->daftar->update(['berhenti_pada' => $berhenti ? now()->toDateString() : null]);

        return back()->with('success', $berhenti ? "{$pelajar->nama} ditanda berhenti selepas bulan ini." : "{$pelajar->nama} aktif semula.");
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
