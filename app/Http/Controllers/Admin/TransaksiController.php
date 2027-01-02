<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Daftar;
use App\Models\Transaction;
use App\Models\User;
use App\Services\MesejWasap;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/** CRUD transaksi bayaran (termasuk rekod manual, contoh: tunai). */
class TransaksiController extends Controller
{
    private const STATUS = ['success', 'pending', 'failed'];

    public function index(Request $request, MesejWasap $wasap): Response
    {
        $cari = trim((string) $request->query('cari', ''));
        $status = $request->query('status', 'semua');

        $senarai = Transaction::query()
            ->with('daftar:id,student_name,guardian_first_name,guardian_mobile')
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('bill_code', 'like', "%{$cari}%")
                ->orWhereHas('daftar', fn ($q) => $q->where('student_name', 'like', "%{$cari}%"))))
            ->when(in_array($status, self::STATUS, true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Transaction $t) => [
                ...$t->only(['id', 'daftar_id', 'type', 'bulan', 'tahun', 'kelas', 'jumlah', 'bill_code', 'status']),
                'pelajar' => $t->daftar?->student_name,
                'tarikh' => $t->tarikh?->format('Y-m-d'),
                // Bila ibu bapa hantar (tekan bayar). `tarikh` bertukar apabila bayaran disahkan
                'dihantar' => $t->created_at?->format('d/m/Y, g:i A'),
                'wasap' => $wasap->resit($t),
            ]);

        return Inertia::render('Transaksi/Index', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari, 'status' => $status],
            'jumlah' => [
                'semua' => Transaction::count(),
                'success' => Transaction::where('status', 'success')->count(),
                'pending' => Transaction::where('status', 'pending')->count(),
                'failed' => Transaction::where('status', 'failed')->count(),
                'kutipan' => (float) Transaction::where('status', 'success')->sum('jumlah'),
            ],
            'senaraiDaftar' => Daftar::orderBy('student_name')->get(['id', 'student_name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->sahkan($request);
        $data['bill_code'] = 'MANUAL-'.Str::upper(Str::random(8));

        Transaction::create($data);

        return back()->with('success', 'Transaksi ditambah.');
    }

    public function update(Request $request, Transaction $transaksi): RedirectResponse
    {
        $transaksi->update($this->sahkan($request));

        return back()->with('success', 'Transaksi dikemas kini.');
    }

    public function destroy(Transaction $transaksi): RedirectResponse
    {
        $transaksi->delete();

        return back()->with('success', 'Transaksi dipadam.');
    }

    private function sahkan(Request $request): array
    {
        $data = $request->validate([
            'daftar_id' => ['required', 'exists:daftars,id'],
            'type' => ['required', Rule::in(['registration', 'monthly', 'module', 'other'])],
            'bulan' => ['nullable', 'required_if:type,monthly', 'string', 'max:20'],
            'tahun' => ['nullable', 'required_if:type,monthly', 'integer', 'between:2020,2100'],
            'jumlah' => ['required', 'numeric', 'min:0', 'max:999999'],
            'status' => ['required', Rule::in(self::STATUS)],
            'tarikh' => ['nullable', 'date'],
        ]);

        // Bulan & tahun hanya untuk yuran bulanan
        if ($data['type'] !== 'monthly') {
            $data['bulan'] = null;
            $data['tahun'] = null;
        }

        // Kelas, harga dan akaun ibu bapa diambil daripada pendaftaran
        $daftar = Daftar::find($data['daftar_id']);
        $data['kelas'] = $daftar->kelas;
        $data['harga_kelas'] = $daftar->harga_kelas;
        $data['user_id'] = User::where('email', $daftar->guardian_email)->value('id');

        return $data;
    }
}
