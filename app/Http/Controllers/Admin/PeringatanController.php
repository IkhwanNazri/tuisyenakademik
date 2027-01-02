<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hantaran;
use App\Models\Pelajar;
use App\Models\PeringatanKelas;
use App\Services\HantarPeringatan;
use App\Services\JulatMasa;
use App\Services\MesejWasap;
use App\Services\PushAuto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Peringatan kelas. "Hantar" = alert di dashboard + email + WhatsApp (jika disambung) kepada semua ibu bapa kelas itu.
 */
class PeringatanController extends Controller
{
    public function __construct(private HantarPeringatan $penghantar) {}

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
                ...JulatMasa::medan($p->masa),
                'tarikh' => $p->tarikh->toDateString(),
                'gambar' => $p->pautanBanner(),
                'masaLengkap' => $p->masaLengkap(),
                'dihantar' => $p->dihantar_pada?->format('d/m/Y H:i'),
                'hantar_pada' => $p->hantar_pada?->format('Y-m-d\TH:i'),
                'dijadualkan' => $p->dihantar_pada ? null : $p->hantar_pada?->format('d/m/Y H:i'),
                'wasapGroup' => $p->masaLengkap() ? $wasap->peringatanKelas($p) : null,
                'penerima' => $this->penerima($p, $wasap),
            ]);

        return Inertia::render('Peringatan/Index', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari],
            'jumlah' => [
                'semua' => PeringatanKelas::count(),
                'akanDatang' => PeringatanKelas::whereDate('tarikh', '>=', now())->count(),
            ],
            'belumDihantar' => $this->belumDihantar()->get()->filter->masaLengkap()->map->only(['id', 'kelas', 'topik'])->values(),
            'saluran' => HantarPeringatan::saluran(),
            'adaPush' => PushAuto::aktif(),
            'emelUjian' => HantarPeringatan::emelUjian(),
            'senaraiKelas' => collect(config('pakej.kelas'))->map(fn (array $k) => ['nama' => $k['nama'], 'masa' => $k['masa']]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $peringatan = PeringatanKelas::create($this->sahkan($request));

        if ($this->hantarSekarang($peringatan)) {
            return back()->with('success', $this->ayat($this->lancar($peringatan)));
        }

        return back()->with('success', 'Peringatan disimpan. Tekan Hantar untuk maklumkan ibu bapa.');
    }

    public function update(Request $request, PeringatanKelas $peringatan): RedirectResponse
    {
        $data = $this->sahkan($request);

        if (isset($data['gambar'])) {
            $this->padamGambar($peringatan);
        }

        $peringatan->fill($data);

        // Jadual baru pada masa depan: hantar sekali lagi bila sampai masanya
        if ($peringatan->isDirty('hantar_pada') && $peringatan->hantar_pada?->isFuture()) {
            $peringatan->dihantar_pada = null;
        }

        $tukarJadual = $peringatan->isDirty('hantar_pada');
        $peringatan->save();

        // Isi berubah = ibu bapa boleh dihantar mesej yang baru
        if ($peringatan->wasChanged()) {
            Hantaran::untuk('kelas', (string) $peringatan->id)->delete();
        }

        if ($tukarJadual && $this->hantarSekarang($peringatan)) {
            return back()->with('success', $this->ayat($this->lancar($peringatan)));
        }

        return back()->with('success', 'Peringatan dikemas kini.');
    }

    public function destroy(PeringatanKelas $peringatan): RedirectResponse
    {
        $this->padamGambar($peringatan);
        Hantaran::untuk('kelas', (string) $peringatan->id)->delete();
        $peringatan->delete();

        return back()->with('success', 'Peringatan dipadam.');
    }

    public function hantar(PeringatanKelas $peringatan): RedirectResponse
    {
        if (! $peringatan->masaLengkap()) {
            return back()->with('error', 'Masa kelas tiada am/pm. Tekan Edit dan isi masa dahulu.');
        }

        return back()->with('success', $this->ayat($this->lancar($peringatan)));
    }

    /** Ingatkan sekali lagi: semua ibu bapa kelas itu dapat semula, termasuk yang sudah menerima. */
    public function ingatkan(PeringatanKelas $peringatan): RedirectResponse
    {
        if (! $peringatan->masaLengkap()) {
            return back()->with('error', 'Masa kelas tiada am/pm. Tekan Edit dan isi masa dahulu.');
        }

        // Yang sedang dihantar dibiarkan, supaya tekan dua kali tidak menghantar dua kali
        Hantaran::untuk('kelas', (string) $peringatan->id)->where('status', '!=', Hantaran::MENUNGGU)->delete();

        return back()->with('success', $this->ayat($this->lancar($peringatan)));
    }

    /** Semua peringatan akan datang yang belum dihantar, sekali tekan. */
    public function hantarSemua(): RedirectResponse
    {
        $bil = $this->belumDihantar()->get()->filter->masaLengkap()->sum(fn (PeringatanKelas $p) => $this->lancar($p));

        return back()->with('success', $this->ayat($bil));
    }

    /** Admin pilih masa sekarang (atau yang sudah lepas): tidak perlu tunggu jadual. */
    private function hantarSekarang(PeringatanKelas $peringatan): bool
    {
        // Lebihan seminit: jam telefon admin mungkin cepat sedikit daripada server
        return $peringatan->hantar_pada?->lte(now()->addMinute()) && $peringatan->tarikh->gte(today()) && $peringatan->masaLengkap();
    }

    private function lancar(PeringatanKelas $peringatan): int
    {
        // Tanpa ubah updated_at, supaya link banner kekal sama
        PeringatanKelas::withoutTimestamps(fn () => $peringatan->update(['dihantar_pada' => now()]));

        return $this->penghantar->kelas($peringatan);
    }

    private function ayat(int $bil): string
    {
        return $bil > 0
            ? "Alert sudah keluar di dashboard. {$bil} mesej sedang dihantar."
            : 'Alert sudah keluar di dashboard. Tiada mesej baru untuk dihantar.';
    }

    private function belumDihantar(): Builder
    {
        return PeringatanKelas::whereDate('tarikh', '>=', now())->whereNull('dihantar_pada')->whereNull('hantar_pada');
    }

    /** Ibu bapa dalam kelas ini, dengan status email/WhatsApp dan link WhatsApp manual. */
    private function penerima(PeringatanKelas $peringatan, MesejWasap $wasap): array
    {
        $status = Hantaran::untuk('kelas', (string) $peringatan->id)->get()->groupBy('daftar_id');

        return $this->penghantar->pelajarKelas($peringatan->kelas)
            ->map(fn (Pelajar $p) => [
                'id' => $p->id,
                'pelajar' => $p->nama,
                'penjaga' => $p->daftar->guardian_first_name,
                'wasap' => filled($p->daftar->guardian_mobile) ? $wasap->peringatanKelas($peringatan, $p) : null,
                'hantaran' => ($status[$p->daftar_id] ?? collect())->map->only(['saluran', 'status', 'ralat'])->values(),
            ])
            ->values()
            ->all();
    }

    private function sahkan(Request $request): array
    {
        $data = $request->validate([
            'kelas' => ['required', Rule::in(array_column(config('pakej.kelas'), 'nama'))],
            'topik' => ['required', 'string', 'max:120'],
            'tarikh' => ['required', 'date'],
            'nota' => ['nullable', 'string', 'max:200'],
            'hantar_pada' => ['nullable', 'date'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            ...JulatMasa::PERATURAN,
        ], JulatMasa::MESEJ);

        // Masa kosong = ikut jadual biasa kelas itu
        $masa = JulatMasa::teks($data['mula'] ?? null, $data['tamat'] ?? null)
            ?? collect(config('pakej.kelas'))->firstWhere('nama', $data['kelas'])['masa'];

        // Tiada gambar baru = kekalkan gambar lama
        return [
            ...Arr::except($data, ['mula', 'tamat', 'gambar']),
            'masa' => $masa,
            ...($request->hasFile('gambar') ? ['gambar' => $request->file('gambar')->store('peringatan', 'public')] : []),
        ];
    }

    private function padamGambar(PeringatanKelas $peringatan): void
    {
        if ($peringatan->gambar) {
            Storage::disk('public')->delete($peringatan->gambar);
        }
    }
}
