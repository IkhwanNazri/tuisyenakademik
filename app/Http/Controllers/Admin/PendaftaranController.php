<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Daftar;
use App\Models\Kelas;
use App\Models\Pelajar;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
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
            ->through(fn (Daftar $d) => [
                ...$d->only([
                    'id', 'student_name', 'mykid', 'gender', 'kelas', 'harga_kelas', 'alamat',
                    'guardian_first_name', 'guardian_email', 'guardian_mobile', 'status',
                ]),
                'adaAkaun' => Transaction::where('daftar_id', $d->id)
                    ->where('type', 'registration')
                    ->where('status', 'success')
                    ->whereNotNull('user_id')
                    ->exists(),
            ]);

        return Inertia::render('Pendaftaran/Index', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari, 'status' => $status],
            'jumlah' => [
                'semua' => Daftar::count(),
                'paid' => Daftar::where('status', 'paid')->count(),
            ],
            // Senarai Kelas (admin) + kelas pada borang awam
            'senaraiKelas' => Kelas::orderBy('nama')->pluck('nama')
                ->merge(collect(config('pakej.kelas'))->pluck('nama'))
                ->unique()
                ->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->sahkan($request);

        // Kata laluan rawak: ibu bapa guna "Lupa Password" untuk tetapkan sendiri
        $data['password'] = Str::random(16);

        // Dua lajur ini wajib dalam jadual tetapi tiada dalam $fillable
        $daftar = new Daftar($data);
        $daftar->year_intake = (string) now()->year;
        $daftar->enrollment_start = now()->toDateString();
        $daftar->save();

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

    /**
     * Pelajar sedia ada: admin buka akaun, ibu bapa tetapkan password sendiri melalui link.
     * Jika akaun sudah ada, link baru sahaja dibuat.
     */
    public function bukaAkaun(Daftar $daftar): RedirectResponse
    {
        $user = User::where('email', $daftar->guardian_email)->first();

        if ($user && $user->role !== User::ROLE_USER) {
            return back()->with('error', 'Emel ini milik akaun staf. Guna emel lain untuk ibu bapa.');
        }

        $user = DB::transaction(function () use ($daftar, $user) {
            $user ??= User::create([
                'name' => $daftar->guardian_first_name,
                'email' => $daftar->guardian_email,
                'password' => Str::random(32),
                'role' => User::ROLE_USER,
            ]);

            $this->sambungAnak($daftar, $user);

            return $user;
        });

        return back()->with([
            'success' => "Akaun {$user->name} sedia. Hantar link password kepada ibu bapa.",
            'pautanAkaun' => $this->pautanWasap($daftar, $user),
        ]);
    }

    /** Sambungkan pelajar ini kepada akaun ibu bapa. */
    private function sambungAnak(Daftar $daftar, User $user): void
    {
        $daftar->update(['status' => 'paid']);

        $pendaftaran = Transaction::where('daftar_id', $daftar->id)
            ->where('type', 'registration')
            ->where('status', 'success')
            ->first();

        if ($pendaftaran) {
            $pendaftaran->update(['user_id' => $user->id]);
        } else {
            Transaction::create([
                'user_id' => $user->id,
                'daftar_id' => $daftar->id,
                'type' => 'registration',
                'kelas' => $daftar->kelas,
                'harga_kelas' => $daftar->harga_kelas,
                'jumlah' => 0, // pelajar lama: tiada bayaran pendaftaran
                'bill_code' => 'MANUAL-'.Str::upper(Str::random(8)),
                'status' => 'success',
                'tarikh' => now(),
            ]);
        }

        Pelajar::firstOrCreate(['daftar_id' => $daftar->id], [
            'nama' => $daftar->student_name,
            'kelas' => $daftar->kelas,
            'kelas_id' => Kelas::where('nama', $daftar->kelas)->value('id'),
        ]);
    }

    /** Link wa.me (percuma): admin tekan, WhatsApp terbuka dengan mesej siap ditulis. */
    private function pautanWasap(Daftar $daftar, User $user): string
    {
        $pautan = URL::temporarySignedRoute('akaun.password', now()->addDays(7), [
            'user' => $user->id,
            'cop' => sha1($user->password), // link mati sebaik password ditukar
        ]);

        $mesej = "Salam {$user->name}. Akaun Pusat Tuisyen Akademik Terbilang untuk {$daftar->student_name} sudah sedia.\n\n"
            ."Tetapkan password di sini (sah 7 hari):\n{$pautan}\n\nEmel login: {$user->email}";

        // 012-345 6789 -> 60123456789
        $telefon = preg_replace('/\D/', '', $daftar->guardian_mobile);
        $telefon = preg_replace('/^0/', '60', $telefon);

        return "https://wa.me/{$telefon}?text=".rawurlencode($mesej);
    }

    private function sahkan(Request $request): array
    {
        return $request->validate([
            'student_name' => ['required', 'string', 'max:255'],
            'mykid' => ['required', 'string', 'max:20'],
            'gender' => ['required', 'string', 'max:20'],
            'kelas' => ['required', 'string', 'max:100'],
            'harga_kelas' => ['required', 'numeric', 'min:0'],
            'alamat' => ['required', 'string', 'max:500'],
            'guardian_first_name' => ['required', 'string', 'max:255'],
            'guardian_email' => ['required', 'email', 'max:255'],
            'guardian_mobile' => ['required', 'string', 'max:20'],
            'status' => ['required', 'string', 'max:20'],
        ]);
    }
}
