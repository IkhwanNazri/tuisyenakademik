<?php

namespace Tests\Feature;

use App\Models\Daftar;
use App\Models\Kelas;
use App\Models\Pelajar;
use App\Models\PeringatanKelas;
use App\Models\Ujian;
use App\Models\User;
use App\Services\MesejWasap;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PeringatanDanPendaftaranTest extends TestCase
{
    use RefreshDatabase;

    private function pengguna(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function admin(): User
    {
        return $this->pengguna('admin');
    }

    private function daftar(array $ubah = []): Daftar
    {
        $wajib = [];
        foreach (\Schema::getColumns('daftars') as $lajur) {
            if (! $lajur['nullable'] && $lajur['default'] === null && ! $lajur['auto_increment']) {
                $wajib[$lajur['name']] = 'x';
            }
        }

        return Daftar::forceCreate([...$wajib, 'student_name' => 'Ali', 'kelas' => 'Tahun 5 & 6', 'mykid' => '150102-10-1234', 'status' => 'paid', ...$ubah]);
    }

    private function borang(array $ubah = []): array
    {
        return [
            'kelas' => 'Tahun 5 & 6', 'student_name' => 'Abu', 'mykid' => '150102101234', 'umur' => '11 Tahun', 'gender' => 'Male', 'alamat' => 'Jalan 1',
            'guardian_first_name' => 'Ibu Abu', 'guardian_email' => 'baru@example.test', 'guardian_mobile' => '0123456789',
            'password' => 'rahsia-123', 'password_confirmation' => 'rahsia-123', ...$ubah,
        ];
    }

    private function peringatan(array $ubah = []): array
    {
        return ['kelas' => 'Tahun 5 & 6', 'topik' => 'Bab 5', 'tarikh' => now()->addDay()->toDateString(), 'mula' => '20:00', 'tamat' => '22:00', ...$ubah];
    }

    public function test_mykid_dan_email_yang_sudah_didaftarkan_dikesan(): void
    {
        $this->daftar();
        User::factory()->create(['email' => 'lama@example.test']);

        $this->postJson('/daftar/semak', ['mykid' => '150102101234'])->assertExactJson(['mykid' => true, 'guardian_email' => false]);
        $this->postJson('/daftar/semak', ['guardian_email' => 'lama@example.test'])->assertExactJson(['mykid' => false, 'guardian_email' => true]);

        $this->post('/daftar', $this->borang())->assertSessionHasErrors('mykid');
        $this->post('/daftar', $this->borang(['mykid' => '150102109999', 'guardian_email' => 'lama@example.test']))->assertSessionHasErrors('guardian_email');
        $this->assertSame(1, Daftar::count());
    }

    public function test_pendaftaran_yang_belum_dibayar_boleh_dicuba_semula(): void
    {
        $this->daftar(['status' => 'pending']);

        $this->postJson('/daftar/semak', ['mykid' => '150102101234'])->assertJson(['mykid' => false]);
    }

    public function test_mesej_wasap_kelas_ada_link_dan_waktu_am_pm(): void
    {
        $this->actingAs($this->admin())->post('/panel/peringatan', $this->peringatan())->assertSessionHasNoErrors();
        $peringatan = PeringatanKelas::first();
        $this->assertSame('8.00pm - 10.00pm', $peringatan->masa);

        $mesej = urldecode(app(MesejWasap::class)->peringatanKelas($peringatan));
        $this->assertStringContainsString('8.00pm - 10.00pm', $mesej);
        $this->assertStringContainsString("/kelas/{$peringatan->kod}", $mesej);
    }

    public function test_masa_kosong_ikut_jadual_dan_masa_tanpa_am_pm_tidak_boleh_dihantar(): void
    {
        $this->actingAs($this->admin())->post('/panel/peringatan', $this->peringatan(['mula' => '', 'tamat' => '']));
        $this->assertSame('8.00pm - 10.00pm', PeringatanKelas::first()->masa);

        $this->post('/panel/peringatan', $this->peringatan(['mula' => '22:00', 'tamat' => '20:00']))->assertSessionHasErrors('tamat');

        $lama = PeringatanKelas::create(['kelas' => 'Tahun 5 & 6', 'topik' => 'Lama', 'tarikh' => now(), 'masa' => '11.15']);
        $this->post("/panel/peringatan/{$lama->id}/hantar")->assertSessionHas('error');
        $this->assertNull($lama->fresh()->dihantar_pada);
    }

    public function test_page_peringatan_ada_thumbnail_dan_banner_boleh_dibuka_tanpa_login(): void
    {
        Storage::fake('public');
        $peringatan = PeringatanKelas::create(['kelas' => 'Tahun 5 & 6', 'topik' => 'Bab 5', 'tarikh' => now(), 'masa' => '8.00pm - 10.00pm']);

        $this->get($peringatan->pautan())->assertOk()->assertSee('og:image', false)->assertSee('/banner?v=', false);
        $this->get('/kelas/tiada')->assertNotFound();

        $this->assertBanner($peringatan);

        $this->actingAs($this->admin())->put("/panel/peringatan/{$peringatan->id}", $this->peringatan(['gambar' => UploadedFile::fake()->image('b.png', 800, 800)]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertExists($peringatan->fresh()->gambar);
        $this->assertBanner($peringatan->fresh());
    }

    private function assertBanner(PeringatanKelas $peringatan): void
    {
        $isi = $this->get($peringatan->pautanBanner())->assertOk()->assertHeader('Content-Type', 'image/jpeg')->getContent();
        [$lebar, $tinggi] = getimagesizefromstring($isi);
        $this->assertSame([1200, 630], [$lebar, $tinggi]);
    }

    public function test_admin_nampak_semua_kelas_dengan_pelajar(): void
    {
        $kelas = Kelas::firstWhere('nama', 'Tahun 5 & 6');
        Pelajar::create(['nama' => 'Ali', 'kelas' => $kelas->nama, 'kelas_id' => $kelas->id, 'daftar_id' => $this->daftar()->id]);

        $this->actingAs($this->admin())->get('/panel/kelas')->assertInertia(fn ($page) => $page
            ->has('senarai.data', count(config('pakej.kelas')))
            ->where('senarai.data', fn ($data) => collect($data)->firstWhere('nama', 'Tahun 5 & 6')['pelajar'][0]['nama'] === 'Ali'));
    }

    public function test_admin_tambah_ujian_dan_ibu_bapa_nampak_ujian_kelas_anak_sahaja(): void
    {
        $data = ['kelas' => 'Tahun 5 & 6', 'nama' => 'Ujian Januari', 'subjek' => 'Sains', 'tarikh' => now()->addWeek()->toDateString(), 'mula' => '09:00', 'tamat' => ''];
        $this->actingAs($this->admin())->post('/panel/ujian', $data)->assertSessionHasNoErrors();
        Ujian::create([...$data, 'kelas' => 'Tingkatan 1', 'masa' => null]);
        Ujian::create([...$data, 'tarikh' => now()->subDay(), 'masa' => null]);

        $ibu = $this->pengguna('user');
        $daftar = $this->daftar();
        Pelajar::create(['nama' => 'Ali', 'kelas' => 'Tahun 5 & 6', 'daftar_id' => $daftar->id]);
        \App\Models\Transaction::create(['user_id' => $ibu->id, 'daftar_id' => $daftar->id, 'type' => 'registration', 'kelas' => 'Tahun 5 & 6', 'harga_kelas' => 0, 'jumlah' => 0, 'status' => 'success', 'bill_code' => 'X', 'tarikh' => now()]);

        $this->get('/panel/ujian')->assertOk();
        $this->actingAs($ibu)->get('/user/peperiksaan')->assertInertia(fn ($page) => $page
            ->has('anak.0.akanDatang', 1)->where('anak.0.akanDatang.0.masa', '9.00am'));
        $this->get('/panel/ujian')->assertRedirect();
    }
}
