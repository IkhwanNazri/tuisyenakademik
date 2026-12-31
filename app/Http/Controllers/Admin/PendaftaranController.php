<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Daftar;
use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * CRUD pendaftaran untuk admin & superadmin.
 * (Pendaftaran awam oleh ibu bapa ada dalam App\Http\Controllers\DaftarController)
 */
class PendaftaranController extends Controller
{
    public function index(Request $request): Response
    {
        $cari = trim((string) $request->query('cari', ''));
        $status = $request->query('status', 'semua');

        $senarai = Daftar::query()
            ->when($cari !== '', fn ($q) => $q->where(function ($q) use ($cari) {
                $q->where('student_name', 'like', "%{$cari}%")
                    ->orWhere('guardian_first_name', 'like', "%{$cari}%")
                    ->orWhere('guardian_email', 'like', "%{$cari}%")
                    ->orWhere('mykid', 'like', "%{$cari}%");
            }))
            ->when($status === 'paid', fn ($q) => $q->where('status', 'paid'))
            ->when($status === 'belum', fn ($q) => $q->where(fn ($q) => $q->where('status', '!=', 'paid')->orWhereNull('status')))
            ->latest()
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Daftar $d) => $d->only([
                'id', 'student_name', 'mykid', 'gender', 'kelas', 'jumlah', 'harga_kelas', 'alamat', 'umur',
                'guardian_first_name', 'guardian_email', 'guardian_mobile', 'status',
            ]));

        return Inertia::render('Pendaftaran/Index', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari, 'status' => $status],
            'jumlah' => [
                'semua' => Daftar::count(),
                'paid' => Daftar::where('status', 'paid')->count(),
            ],
            'senaraiKelas' => Kelas::orderBy('nama')->pluck('nama'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->sahkan($request);
        $data['password'] = $request->input('password') ?: 'password';

        Daftar::create($data);

        return back()->with('success', 'Pendaftaran ditambah.');
    }

    public function update(Request $request, Daftar $daftar): RedirectResponse
    {
        $daftar->update($this->sahkan($request));

        return back()->with('success', 'Pendaftaran dikemas kini.');
    }

    public function destroy(Daftar $daftar): RedirectResponse
    {
        $daftar->delete();

        return back()->with('success', 'Pendaftaran dipadam.');
    }

    private function sahkan(Request $request): array
    {
        return $request->validate([
            'student_name' => ['required', 'string', 'max:255'],
            'mykid' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'string', 'max:20'],
            'kelas' => ['nullable', 'string', 'max:100'],
            'umur' => ['nullable', 'integer', 'min:1', 'max:99'],
            'jumlah' => ['nullable', 'numeric', 'min:0'],
            'harga_kelas' => ['nullable', 'numeric', 'min:0'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'guardian_first_name' => ['required', 'string', 'max:255'],
            'guardian_email' => ['required', 'email', 'max:255'],
            'guardian_mobile' => ['nullable', 'string', 'max:20'],
            'status' => ['nullable', 'string', 'max:20'],
        ]);
    }
}
