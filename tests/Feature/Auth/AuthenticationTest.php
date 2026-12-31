<?php

namespace Tests\Feature\Auth;

use App\Models\Daftar;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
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

    /** Akaun ibu bapa dengan seorang anak yang sudah berdaftar. */
    private function anak(User $ibuBapa, string $mykid, array $ubah = [], bool $transaksi = true): Daftar
    {
        $wajib = [];
        foreach (Schema::getColumns('daftars') as $lajur) {
            if (! $lajur['nullable'] && $lajur['default'] === null && ! $lajur['auto_increment']) {
                $wajib[$lajur['name']] = 'x';
            }
        }

        $daftar = Daftar::forceCreate([...$wajib, 'student_name' => 'Ali', 'kelas' => 'Tahun 5', 'mykid' => $mykid,
            'guardian_email' => $ibuBapa->email, 'status' => 'paid', ...$ubah]);

        if ($transaksi) {
            Transaction::create(['user_id' => $ibuBapa->id, 'daftar_id' => $daftar->id, 'type' => 'registration', 'kelas' => 'Tahun 5',
                'harga_kelas' => 80, 'jumlah' => 80, 'bill_code' => 'BIL'.$daftar->id, 'status' => 'success', 'tarikh' => now()]);
        }

        return $daftar;
    }

    public function test_ibu_bapa_login_dengan_ic_mana_mana_anak(): void
    {
        $ibu = User::factory()->create(['role' => User::ROLE_USER]);
        $this->anak($ibu, '150102-10-1234');
        $this->anak($ibu, '170304105678', transaksi: false);

        foreach (['150102101234', '150102-10-1234', '150102 10 1234', '170304-10-5678'] as $ic) {
            $this->post('/login', ['ic' => $ic, 'password' => 'password'])->assertRedirect('/dashboard');
            $this->assertAuthenticatedAs($ibu);
            $this->post('/logout');
        }
    }

    public function test_ic_masih_sah_selepas_email_akaun_ditukar(): void
    {
        $ibu = User::factory()->create(['role' => User::ROLE_USER]);
        $this->anak($ibu, '150102101234');
        $ibu->update(['email' => 'baru@example.test']);

        $this->post('/login', ['ic' => '150102101234', 'password' => 'password']);

        $this->assertAuthenticatedAs($ibu);
    }

    public function test_ic_salah_ditolak_dengan_mesej_yang_sama(): void
    {
        $ibu = User::factory()->create(['role' => User::ROLE_USER]);
        $this->anak($ibu, '150102101234');
        $this->anak($ibu, '180102101234', ['status' => 'pending'], transaksi: false); // belum bayar

        foreach ([['150102101234', 'salah'], ['999999999999', 'password'], ['180102101234', 'password']] as [$ic, $password]) {
            $this->post('/login', ['ic' => $ic, 'password' => $password])->assertSessionHas('error', 'No. IC atau password salah.');
            $this->assertGuest();
        }

        foreach (['', '12345', 'abcdefghijkl', ['150102101234']] as $ic) {
            $this->post('/login', ['ic' => $ic, 'password' => 'password'])->assertSessionHasErrors('ic');
        }
    }

    public function test_ic_tidak_membuka_akaun_staf(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->anak($admin, '150102101234');

        $this->post('/login', ['ic' => '150102101234', 'password' => 'password']);
        $this->assertGuest();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect('/panel');
    }

    public function test_cubaan_ic_dihadkan(): void
    {
        $ibu = User::factory()->create(['role' => User::ROLE_USER]);
        $this->anak($ibu, '150102101234');

        // Tukar cara taip tidak memberi cubaan tambahan
        foreach (['150102101234', '150102-10-1234', '150102 101234', '150102101234', '150102-101234'] as $ic) {
            $this->post('/login', ['ic' => $ic, 'password' => 'salah']);
        }

        $this->post('/login', ['ic' => '150102101234', 'password' => 'password']);
        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
