<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Daftar;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(): Response
    {
        return Inertia::render('Profil/Index');
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $emelLama = $user->email;
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        DB::transaction(function () use ($user, $emelLama) {
            $user->save();

            if ($user->wasChanged('email') && $user->role === User::ROLE_USER) {
                $this->tukarEmelAnak($user, $emelLama);
            }
        });

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /** Peringatan dihantar ke emel pada pendaftaran anak, jadi ia mesti ikut emel baru akaun. */
    private function tukarEmelAnak(User $user, string $emelLama): void
    {
        Daftar::where('guardian_email', $emelLama)
            ->orWhereIn('id', $user->transactions()->where('type', 'registration')->where('status', 'success')->select('daftar_id'))
            ->update(['guardian_email' => $user->email]);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
