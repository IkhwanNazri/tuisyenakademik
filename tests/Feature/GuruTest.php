<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Pelajar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruTest extends TestCase
{
    use RefreshDatabase;

    private function akaun(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function guru(array $kelas): User
    {
        $user = $this->akaun('guru');
        Guru::create(['user_id' => $user->id, 'nama' => $user->name, 'kelas' => $kelas]);

        return $user;
    }

    private function borang(array $ubah = []): array
    {
        return [
            'nama' => 'Cikgu Lina', 'emel' => 'lina@example.test', 'password' => 'rahsia-123',
            'kelas' => ['Tahun 5 & 6'], ...$ubah,
        ];
    }

    public function test_admin_lantik_guru_dan_guru_boleh_login(): void
    {
        $this->actingAs($this->akaun('admin'))->post('/panel/guru', $this->borang())->assertSessionHasNoErrors();
        $this->post('/logout');

        $this->post('/login', ['email' => 'lina@example.test', 'password' => 'rahsia-123'])->assertRedirect('/guru');
        $this->get('/guru')->assertOk();
        $this->get('/guru/jadual')->assertOk();
        $this->get('/guru/pelajar')->assertOk();
        $this->get('/guru/imbas-qr')->assertOk();
    }

    public function test_emel_yang_sudah_ada_akaun_tidak_boleh_jadi_guru(): void
    {
        $bos = $this->akaun('superadmin');

        $this->actingAs($this->akaun('admin'))
            ->post('/panel/guru', $this->borang(['emel' => $bos->email]))
            ->assertSessionHasErrors('emel');

        $this->assertSame('superadmin', $bos->fresh()->role);
    }

    public function test_edit_tanpa_password_kekalkan_password_lama_dan_padam_buang_akaun(): void
    {
        $this->actingAs($this->akaun('admin'))->post('/panel/guru', $this->borang());
        $guru = Guru::first();
        $lama = $guru->user->password;

        $this->put("/panel/guru/{$guru->id}", $this->borang(['nama' => 'Lina Baru', 'password' => '', 'kelas' => []]))->assertSessionHasNoErrors();
        $this->assertSame($lama, $guru->user->fresh()->password);
        $this->assertSame([], $guru->fresh()->kelas);

        $this->delete("/panel/guru/{$guru->id}");
        $this->assertDatabaseMissing('users', ['email' => 'lina@example.test']);
        $this->assertDatabaseCount('gurus', 0);
    }

    public function test_guru_tidak_boleh_masuk_halaman_admin_dan_ibu_bapa(): void
    {
        $this->actingAs($this->guru(['Tahun 5 & 6']));

        foreach (['/panel', '/panel/guru', '/panel/transaksi', '/panel/setting', '/dashboard', '/user/prestasi'] as $url) {
            $this->get($url)->assertRedirect('/guru');
        }
        $this->post('/panel/guru', $this->borang())->assertRedirect('/guru');
        $this->assertDatabaseMissing('users', ['email' => 'lina@example.test']);
        $this->get('/portal-guru')->assertForbidden();
    }

    public function test_ibu_bapa_tidak_boleh_masuk_halaman_guru(): void
    {
        $this->actingAs($this->akaun('user'))->get('/guru')->assertRedirect('/dashboard');
    }

    public function test_guru_hanya_nampak_dan_imbas_pelajar_kelas_sendiri(): void
    {
        $sendiri = Pelajar::create(['nama' => 'Ali', 'kelas' => 'Tahun 5 & 6']);
        $lain = Pelajar::create(['nama' => 'Siti', 'kelas' => 'Tahun 3 & 4']);
        $this->actingAs($this->guru(['Tahun 5 & 6']));

        $this->get('/guru/pelajar')->assertInertia(fn ($page) => $page->has('pelajar', 1)->where('pelajar.0.nama', 'Ali'));
        $this->postJson('/guru/imbas-qr', ['id' => $sendiri->id])->assertOk()->assertJson(['nama' => 'Ali', 'sudahAda' => false]);
        $this->postJson('/guru/imbas-qr', ['id' => $lain->id])->assertForbidden();
        $this->assertDatabaseMissing('kehadirans', ['pelajar_id' => $lain->id]);
        $this->get('/guru')->assertInertia(fn ($page) => $page->has('papan.hadirHariIni', 1)->where('papan.jumlahPelajar', 1));
    }

    public function test_tukar_nama_kelas_ikut_berubah_pada_guru(): void
    {
        $kelas = Kelas::create(['nama' => 'Kelas A', 'harga_pendaftaran' => 1, 'yuran_bulanan' => 1]);
        $guru = $this->guru(['Kelas A']);

        $this->actingAs($this->akaun('admin'))->put("/panel/kelas/{$kelas->id}", ['nama' => 'Kelas B', 'harga_pendaftaran' => 1, 'yuran_bulanan' => 1]);

        $this->assertSame(['Kelas B'], $guru->fresh()->kelasDiajar());
    }
}
