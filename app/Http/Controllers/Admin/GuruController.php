<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

/** Lantik guru: satu rekod guru + satu akaun login (role: guru). */
class GuruController extends Controller
{
    public function index(Request $request): Response
    {
        $cari = trim((string) $request->query('cari', ''));

        $senarai = Guru::query()
            ->with('user:id,email')
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('subjek', 'like', "%{$cari}%")))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Guru $g) => [
                ...$g->only(['id', 'nama', 'no_tel', 'subjek']),
                'emel' => $g->user?->email ?? $g->emel,
                'kelas' => $g->kelas ?? [],
            ]);

        return Inertia::render('Guru/Urus', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari],
            'jumlah' => [
                'semua' => Guru::count(),
                'tiadaKelas' => Guru::all()->filter(fn (Guru $g) => empty($g->kelas))->count(),
            ],
            'senaraiKelas' => Kelas::semuaNama(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->sahkan($request);

        DB::transaction(fn () => $this->simpan(new Guru, $data));

        return back()->with('success', "{$data['nama']} dilantik. Guru boleh login guna emel dan password tadi.");
    }

    public function update(Request $request, Guru $guru): RedirectResponse
    {
        $data = $this->sahkan($request, $guru);

        DB::transaction(fn () => $this->simpan($guru, $data));

        return back()->with('success', 'Maklumat guru dikemas kini.');
    }

    public function destroy(Guru $guru): RedirectResponse
    {
        DB::transaction(function () use ($guru) {
            $akaun = $guru->user;
            $guru->delete();

            if ($akaun?->isGuru()) {
                $akaun->delete();
            }
        });

        return back()->with('success', 'Guru dan akaun login dipadam.');
    }

    private function simpan(Guru $guru, array $data): void
    {
        $akaun = $guru->user ?? new User(['role' => User::ROLE_GURU]);
        $akaun->fill(['name' => $data['nama'], 'email' => $data['emel']]);

        if (! empty($data['password'])) {
            $akaun->password = $data['password'];
        }

        $akaun->save();

        $guru->fill([
            ...collect($data)->only(['nama', 'emel', 'no_tel', 'subjek']),
            'kelas' => array_values($data['kelas'] ?? []),
            'user_id' => $akaun->id,
        ])->save();
    }

    private function sahkan(Request $request, ?Guru $guru = null): array
    {
        $request->merge(['emel' => strtolower(trim((string) $request->input('emel')))]);

        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'emel' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($guru?->user_id)],
            'no_tel' => ['nullable', 'string', 'max:20'],
            'subjek' => ['nullable', 'string', 'max:255'],
            'kelas' => ['nullable', 'array'],
            'kelas.*' => ['string', Rule::in(Kelas::semuaNama())],
            // Edit: kosong = password lama kekal
            'password' => [$guru?->user_id ? 'nullable' : 'required', 'string', Password::defaults()],
        ], [
            'emel.unique' => 'Emel ini sudah ada akaun. Guna emel lain.',
            'password.required' => 'Isi password untuk akaun guru.',
        ]);
    }
}
