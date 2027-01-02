<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Daftar;
use App\Models\Kelas;
use App\Models\Pelajar;
use App\Models\Transaction;
use App\Models\User;
use App\Services\MesejWasap;
use App\Services\YuranBulanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

/**
 * CRUD pendaftaran untuk admin & superadmin.
 * (Pendaftaran awam oleh ibu bapa ada dalam App\Http\Controllers\DaftarController)
 */
class PendaftaranController extends Controller
{
    public function index(Request $request, MesejWasap $wasap): Response
    {
        $cari = trim((string) $request->query('cari', ''));
        $status = $request->query('status', 'semua');

        $senarai = Daftar::query()
            ->when($cari !== '', fn ($q) => $q->where(function ($q) use ($cari) {
                $q->where('student_name', 'like', "%{$cari}%")
                    ->orWhere('guardian_first_name', 'like', "%{$cari}%")
                    ->orWhere('guardian_email', 'like', "%{$cari}%")
                    ->orWhere('guardian_ic', 'like', "%{$cari}%")
                    ->orWhere('mykid', 'like', "%{$cari}%");
            }))
            ->when($status === 'paid', fn ($q) => $q->where('status', 'paid'))
            ->when(in_array($status, ['lama', 'baru'], true), fn ($q) => $q->jenis($status))
            ->when($status === 'belum', fn ($q) => $q->where(fn ($q) => $q->where('status', '!=', 'paid')->orWhereNull('status')))
            ->latest()
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Daftar $d) => [
                ...$d->only([
                    'id', 'student_name', 'mykid', 'gender', 'kelas', 'tingkatan', 'subjek', 'harga_kelas', 'alamat',
                    'guardian_first_name', 'guardian_email', 'guardian_mobile', 'status',
                ]),
                // IC akaun ialah yang dipakai untuk login. Ibu bapa mungkin mengisinya sendiri di Profil
                'guardian_ic' => ($akaun = $d->akaunIbuBapa()) ? $akaun->ic : $d->guardian_ic,
                'jenis' => $d->jenisPelajar(),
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
                'lama' => Daftar::jenis('lama')->count(),
                'baru' => Daftar::jenis('baru')->count(),
            ],
            'ujian' => config('pakej.ujian.aktif') ? ['jumlah' => config('pakej.ujian.jumlah'), 'pautan' => $wasap->ujianBayaran()] : null,
            'infoKelas' => collect(config('pakej.kelas'))->map(fn (array $k) => ['nama' => $k['nama'], 'teks' => $wasap->infoKelas($k)]),
            'senaraiTahap' => collect(config('pakej.kelas'))->flatMap(fn (array $k) => $k['tahap'] ?? array_keys($k['ikut_tingkatan'] ?? []))->values(),
            // Senarai Kelas (admin) + kelas pada borang awam
            'senaraiKelas' => Kelas::orderBy('nama')->pluck('nama')
                ->merge(collect(config('pakej.kelas'))->pluck('nama'))
                ->when(config('pakej.ujian.aktif'), fn ($senarai) => $senarai->push(config('pakej.ujian.nama')))
                ->unique()
                ->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->sahkan($request);

        // "Bayar semua" = harga penuh pendaftaran, admin tidak perlu taip jumlah
        if ($request->bayar_untuk === 'semua') {
            $request->merge(['bayar_jumlah' => $data['harga_kelas'], 'bayar_untuk' => 'registration']);
        }

        // Walk-in yang sudah bayar di kaunter. Kosong = belum bayar apa-apa
        $bayaran = $request->validate([
            'bayar_jumlah' => ['nullable', 'numeric', 'min:0', $request->bayar_untuk === 'registration' ? 'max:'.(float) $data['harga_kelas'] : 'max:9999'],
            'bayar_untuk' => $request->bayar_jumlah > 0 ? ['required', Rule::in(['registration', 'monthly', 'module'])] : ['exclude'],
        ], [
            'bayar_jumlah.max' => 'Jumlah dibayar melebihi harga kelas.',
            'bayar_untuk.required' => 'Pilih bayaran ini untuk apa.',
        ]);

        // Kata laluan rawak: ibu bapa guna "Lupa Password" untuk tetapkan sendiri
        $data['password'] = Str::random(16);

        DB::transaction(function () use ($data, $bayaran, $request) {
            $daftar = Daftar::create($data);

            if (($bayaran['bayar_jumlah'] ?? 0) > 0) {
                $this->rekodTunai($daftar, $bayaran['bayar_untuk'], (float) $bayaran['bayar_jumlah'], $request->user()->id);
            }
        });

        return back()->with('success', 'Pendaftaran ditambah.');
    }

    /** Kod bil menyimpan ID admin yang terima, supaya bayaran di kaunter boleh dikesan. */
    private function rekodTunai(Daftar $daftar, string $untuk, float $jumlah, int $adminId): void
    {
        $bulanan = $untuk === 'monthly';

        Transaction::create([
            'user_id' => User::where('email', $daftar->guardian_email)->where('role', User::ROLE_USER)->value('id'),
            'daftar_id' => $daftar->id,
            'type' => $untuk,
            'bulan' => $bulanan ? YuranBulanan::BULAN[now()->month - 1] : null,
            'tahun' => $bulanan ? now()->year : null,
            'kelas' => $daftar->kelas,
            'harga_kelas' => $untuk === 'registration' ? $daftar->harga_kelas : $jumlah,
            'jumlah' => $jumlah,
            'bill_code' => "TUNAI-A{$adminId}-".Str::upper(Str::random(6)),
            'status' => 'success',
            'tarikh' => now(),
        ]);
    }

    public function update(Request $request, Daftar $daftar): RedirectResponse
    {
        $data = $this->sahkan($request, $akaun = $daftar->akaunIbuBapa());

        DB::transaction(function () use ($daftar, $data, $akaun) {
            $daftar->update($data);
            $akaun?->update(['ic' => $data['guardian_ic'] ?? null]);
        });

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
    public function bukaAkaun(Request $request, Daftar $daftar, MesejWasap $wasap): RedirectResponse
    {
        // Walk-in: ibu bapa bayar sendiri dalam akaun. Tidak = pelajar sedia ada yang sudah settle
        $perluBayar = $request->boolean('perlu_bayar');

        if ($perluBayar && $daftar->harga_kelas <= 0) {
            return back()->with('error', 'Isi harga kelas dahulu sebelum buka akaun.');
        }

        $user = User::where('email', $daftar->guardian_email)->first();

        if ($user && $user->role !== User::ROLE_USER) {
            return back()->with('error', 'Emel ini milik akaun staf. Guna emel lain untuk ibu bapa.');
        }

        $user = DB::transaction(function () use ($daftar, $user, $perluBayar) {
            $user ??= User::create([
                'name' => $daftar->guardian_first_name,
                'email' => $daftar->guardian_email,
                'ic' => User::icBebas($daftar->guardian_ic),
                // Password yang diisi dalam borang daftar (sudah di-hash). Tiada = guna link password
                'password' => $daftar->password ?: Str::random(32),
                'role' => User::ROLE_USER,
            ]);

            $this->sambungAnak($daftar, $user, $perluBayar);
            // Akaun sudah ada, jadi salinan password dalam pendaftaran tidak diperlukan lagi
            Daftar::whereKey($daftar->id)->toBase()->update(['password' => '']);

            return $user;
        });

        return back()->with([
            'success' => "Akaun {$user->name} sedia. Hantar link password kepada ibu bapa.",
            'pautanAkaun' => $wasap->linkPassword($daftar, $user),
        ]);
    }

    /** Sambungkan pelajar ini kepada akaun ibu bapa. */
    private function sambungAnak(Daftar $daftar, User $user, bool $perluBayar): void
    {
        // Bayaran kaunter yang direkod sebelum akaun wujud
        Transaction::where('daftar_id', $daftar->id)->whereNull('user_id')->where('status', 'success')->update(['user_id' => $user->id]);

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
                'jumlah' => 0,
                'bill_code' => ($perluBayar ? Transaction::AWALAN_HUTANG : 'MANUAL-').Str::upper(Str::random(8)),
                'status' => 'success',
                'tarikh' => now(),
            ]);
        }

        // Masih berhutang: kekal dalam "Belum bayar" sehingga bayaran pertama disahkan
        if ($pendaftaran || ! $perluBayar) {
            $daftar->update(['status' => 'paid']);
        }

        Pelajar::firstOrCreate(['daftar_id' => $daftar->id], [
            'nama' => $daftar->student_name,
            'kelas' => $daftar->kelas,
            'kelas_id' => Kelas::where('nama', $daftar->kelas)->value('id'),
        ]);
    }

    private function sahkan(Request $request, ?User $akaun = null): array
    {
        $request->merge(['guardian_ic' => User::bersihIc($request->guardian_ic)]);

        // Tahun/Tingkatan hanya untuk kelas gabungan
        $pakej = collect(config('pakej.kelas'))->firstWhere('nama', $request->kelas);
        $tahap = $pakej['tahap'] ?? array_keys($pakej['ikut_tingkatan'] ?? []);
        if (! $tahap) {
            $request->merge(['tingkatan' => null]);
        }

        return $request->validate([
            'tingkatan' => ['nullable', Rule::in($tahap)],
            'student_name' => ['required', 'string', 'max:255'],
            'mykid' => ['nullable', 'string', 'max:20'],
            'gender' => ['required', 'string', 'max:20'],
            'kelas' => ['required', 'string', 'max:100'],
            'subjek' => ['nullable', 'string', 'max:255'],
            'harga_kelas' => ['required', 'numeric', 'min:0'],
            'alamat' => ['required', 'string', 'max:500'],
            'guardian_first_name' => ['required', 'string', 'max:255'],
            'guardian_ic' => ['bail', 'nullable', 'string', 'digits:12', $akaun ? Rule::unique(User::class, 'ic')->ignore($akaun->id) : 'string'],
            'guardian_email' => ['required', 'email', 'max:255'],
            'guardian_mobile' => ['required', 'string', 'max:20'],
            'status' => ['required', 'string', 'max:20'],
        ], [
            'tingkatan.in' => 'Tahun/Tingkatan tidak sepadan dengan kelas.',
            'guardian_ic.digits' => 'No. IC mestilah 12 digit nombor.',
            'guardian_ic.unique' => 'No. IC ini sudah dipakai akaun lain.',
        ]);
    }
}
