<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_login_dengan_ic_sendiri(): void
    {
        $ibu = User::factory()->create(['role' => User::ROLE_USER, 'ic' => '850102101234']);

        foreach (['850102101234', '850102-10-1234', '850102 10 1234'] as $ic) {
            $this->post('/login', ['ic' => $ic, 'password' => 'password'])->assertRedirect('/dashboard');
            $this->assertAuthenticatedAs($ibu);
            $this->post('/logout');
        }

        $this->post('/login', ['email' => $ibu->email, 'password' => 'password']);
        $this->assertAuthenticatedAs($ibu);
    }

    public function test_ic_salah_ditolak_dengan_mesej_yang_sama(): void
    {
        User::factory()->create(['ic' => '850102101234']);
        User::factory()->create(); // akaun lama tanpa IC

        foreach ([['850102101234', 'salah'], ['999999999999', 'password']] as [$ic, $password]) {
            $this->post('/login', ['ic' => $ic, 'password' => $password])->assertSessionHas('error', 'No. IC atau password salah.');
            $this->assertGuest();
        }

        foreach (['', null, '12345', 'abcdefghijkl', ['850102101234']] as $ic) {
            $this->post('/login', ['ic' => $ic, 'password' => 'password'])->assertSessionHasErrors('ic');
            $this->assertGuest();
        }
    }

    public function test_cubaan_ic_dihadkan(): void
    {
        User::factory()->create(['ic' => '850102101234']);

        // Tukar cara taip tidak memberi cubaan tambahan
        foreach (['850102101234', '850102-10-1234', '850102 101234', '850102101234', '850102-101234'] as $ic) {
            $this->post('/login', ['ic' => $ic, 'password' => 'salah']);
        }

        $this->post('/login', ['ic' => '850102101234', 'password' => 'password']);
        $this->assertGuest();
    }

    public function test_halaman_tamat_tempoh_kembali_dengan_mesej_dan_buang_cookie_lama(): void
    {
        Route::post('/ujian-419', fn () => throw new TokenMismatchException)->middleware('web');

        $jawapan = $this->from('/login')->post('/ujian-419')->assertRedirect('/login')->assertSessionHas('error');
        $dibuang = collect($jawapan->headers->getCookies())->filter(fn ($c) => $c->getDomain() === 'localhost' && $c->isCleared());
        $this->assertCount(2, $dibuang);

        $this->postJson('/ujian-419')->assertStatus(419);
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
