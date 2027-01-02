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
use Tarsoft\Toyyibpay\ToyyibpayFacade;
use Tests\TestCase;

class PeringatanDanPendaftaranTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['pakej.pilih_bebas' => false]);
    }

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
            'kelas' => 'Tahun 5 & 6', 'tingkatan' => 'Tahun 5', 'student_name' => 'Abu', 'mykid' => '150102101234', 'umur' => '11 Tahun', 'gender' => 'Male', 'alamat' => 'Jalan 1',
            'guardian_first_name' => 'Ibu Abu', 'guardian_ic' => '850102-10-1234', 'guardian_email' => 'baru@example.test', 'guardian_mobile' => '0123456789',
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
        User::factory()->create(['email' => 'lama@example.test', 'ic' => '800102101234']);

        $this->postJson('/daftar/semak', ['mykid' => '150102101234'])->assertExactJson(['mykid' => true, 'guardian_ic' => false, 'guardian_email' => false]);
        $this->postJson('/daftar/semak', ['guardian_email' => 'lama@example.test'])->assertExactJson(['mykid' => false, 'guardian_ic' => false, 'guardian_email' => true]);
        $this->postJson('/daftar/semak', ['guardian_ic' => '800102-10-1234'])->assertExactJson(['mykid' => false, 'guardian_ic' => true, 'guardian_email' => false]);

        $this->post('/daftar', $this->borang())->assertSessionHasErrors('mykid');
        $this->post('/daftar', $this->borang(['mykid' => '150102109999', 'guardian_email' => 'lama@example.test']))->assertSessionHasErrors('guardian_email');
        $this->post('/daftar', $this->borang(['mykid' => '', 'guardian_ic' => '800102101234']))->assertSessionHasErrors('guardian_ic');
        $this->post('/daftar', $this->borang(['mykid' => '', 'guardian_ic' => '']))->assertSessionHasErrors('guardian_ic');
        $this->assertSame(1, Daftar::count());
    }

    public function test_anak_tanpa_mykid_boleh_didaftarkan(): void
    {
        ToyyibpayFacade::shouldReceive('createBill')->times(3)->andReturn([(object) ['BillCode' => 'BIL1']]);
        ToyyibpayFacade::shouldReceive('billPaymentLink')->andReturn('https://bayar.test/BIL1');

        $this->post('/daftar', $this->borang(['mykid' => '']))->assertRedirect('https://bayar.test/BIL1');
        $this->assertNull(Daftar::first()->mykid);
        $this->assertSame('850102101234', Daftar::first()->guardian_ic);

        // MyKid diisi tetapi tidak cukup digit
        $this->post('/daftar', $this->borang(['mykid' => '123']))->assertSessionHas('error');
        $this->assertSame(1, Daftar::count());

        // Dua anak tanpa MyKid tidak dianggap pendua
        Daftar::first()->update(['status' => 'paid']);
        $this->post('/daftar', $this->borang(['mykid' => '', 'student_name' => 'Adik']))->assertRedirect('https://bayar.test/BIL1');

        // Sudah login: akaun lama tanpa IC tetap boleh mendaftar anak lain
        $this->actingAs($this->pengguna('user'))->post('/daftar', $this->borang(['mykid' => '', 'guardian_ic' => '']))->assertRedirect('https://bayar.test/BIL1');
    }

    public function test_admin_tambah_anak_ke_akaun_lama_tanpa_bayaran(): void
    {
        // Database live tiada dua lajur lama ini
        \Schema::table('daftars', fn ($jadual) => $jadual->dropColumn(['year_intake', 'enrollment_start']));
        $ibu = $this->pengguna('user');

        $this->actingAs($this->admin())->post('/panel/pendaftaran', [
            'student_name' => 'Ali', 'mykid' => '', 'gender' => 'Lelaki', 'kelas' => 'Tahun 5 & 6', 'harga_kelas' => 120, 'alamat' => 'Jalan 1',
            'guardian_first_name' => 'Ibu', 'guardian_email' => $ibu->email, 'guardian_mobile' => '0123456789', 'status' => 'pending',
        ])->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->post('/panel/pendaftaran/'.Daftar::first()->id.'/akaun')->assertSessionHas('success');

        $this->assertSame('Ali', $ibu->transactions()->first()->daftar->student_name);
        $this->assertEquals(0, $ibu->transactions()->first()->jumlah);
        $this->assertSame(1, Pelajar::count());
    }

    public function test_admin_mengisi_ic_penjaga_untuk_akaun_lama(): void
    {
        $ibu = $this->pengguna('user');
        $daftar = $this->daftar(['guardian_email' => $ibu->email, 'mykid' => null]);
        User::factory()->create(['ic' => '900102101234']);
        $isi = fn ($ic) => $this->actingAs($this->admin())->put("/panel/pendaftaran/{$daftar->id}", [
            ...$daftar->only(['student_name', 'kelas', 'guardian_email', 'status']), 'gender' => 'Lelaki', 'harga_kelas' => 80, 'alamat' => 'Jalan 1',
            'guardian_first_name' => 'Ibu', 'guardian_mobile' => '0123456789', 'mykid' => '', 'guardian_ic' => $ic,
        ]);

        $isi('900102101234')->assertSessionHasErrors('guardian_ic');
        $isi('850102-10-1234')->assertSessionHasNoErrors();
        $this->assertSame('850102101234', $ibu->fresh()->ic);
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

    public function test_jenis_pelajar_dan_tapisan_pendaftaran(): void
    {
        $this->withoutVite();
        $asas = ['kelas' => 'Tingkatan 1', 'student_name' => 'A', 'guardian_first_name' => 'B', 'guardian_email' => 'b@example.test', 'guardian_mobile' => '0123456789', 'alamat' => 'X', 'gender' => 'Lelaki', 'umur' => '13', 'guardian_ic' => '850102101234', 'password' => 'rahsia-123', 'status' => 'paid'];
        $lama = \App\Models\Daftar::create([...$asas, 'harga_kelas' => 160]);
        $baru = \App\Models\Daftar::create([...$asas, 'harga_kelas' => 190]);

        $this->assertSame(['lama', 'baru'], [$lama->jenisPelajar(), $baru->jenisPelajar()]);
        $this->actingAs($this->admin())->get('/panel/pendaftaran?status=lama')
            ->assertInertia(fn ($p) => $p->has('senarai.data', 1)->where('senarai.data.0.jenis', 'lama')->where('jumlah.baru', 1));
    }

    public function test_ingatkan_jadual_satu_kelas(): void
    {
        $this->travelTo('2027-01-04 09:00'); // Isnin
        $kelas = \App\Models\Kelas::create(['nama' => 'Tingkatan 1', 'harga_pendaftaran' => 30, 'yuran_bulanan' => 80]);
        $admin = $this->admin();

        $this->actingAs($admin)->post("/panel/kelas/{$kelas->id}/ingatkan")->assertSessionHas('success');
        $this->post("/panel/kelas/{$kelas->id}/ingatkan")->assertSessionHas('success');

        $p = \App\Models\PeringatanKelas::sole();
        $this->assertSame('2027-01-09', $p->tarikh->toDateString());
        $this->assertSame('Bahasa Inggeris, Matematik', $p->topik);
    }

    public function test_peringatan_dijadualkan_dihantar_bila_sampai_masa(): void
    {
        $this->travelTo('2027-01-04 09:00');
        $data = ['kelas' => 'Tingkatan 1', 'topik' => 'Bab 1', 'tarikh' => '2027-01-09', 'hantar_pada' => '2027-01-08T20:00'];
        $this->actingAs($this->admin())->post('/panel/peringatan', $data)->assertSessionHasNoErrors();

        $this->artisan('peringatan:hantar');
        $this->assertNull(\App\Models\PeringatanKelas::sole()->dihantar_pada);

        $this->travelTo('2027-01-08 20:01');
        $this->artisan('peringatan:hantar');
        $this->assertNotNull(\App\Models\PeringatanKelas::sole()->dihantar_pada);
    }

    public function test_masa_hantar_sekarang_terus_dihantar_dan_ingatkan_jadual_sampai_kepada_semua(): void
    {
        $this->travelTo('2027-01-02 13:00'); // Sabtu: Matematik dan BM
        $daftar = $this->daftar(['kelas' => 'Tingkatan 4 & 5', 'subjek' => 'Bahasa Inggeris']);
        Pelajar::create(['nama' => 'Ali', 'kelas' => 'Tingkatan 4 & 5', 'daftar_id' => $daftar->id]);
        $kelas = \App\Models\Kelas::firstOrCreate(['nama' => 'Tingkatan 4 & 5'], ['harga_pendaftaran' => 30, 'yuran_bulanan' => 50]);
        $hantaran = fn () => \App\Models\Hantaran::where('jenis', 'kelas')->where('saluran', 'emel')->where('daftar_id', $daftar->id)->count();

        $this->actingAs($this->admin())->post("/panel/kelas/{$kelas->id}/ingatkan")->assertSessionHas('success');
        $this->assertSame(1, $hantaran());

        $this->post('/panel/peringatan', ['kelas' => 'Tingkatan 4 & 5', 'topik' => 'Bab 1', 'tarikh' => '2027-01-02', 'hantar_pada' => '2027-01-02T13:00'])->assertSessionHasNoErrors();
        $this->assertSame(1, \App\Models\PeringatanKelas::latest('id')->first()->dihantar_pada ? 1 : 0);
        $this->assertSame(2, $hantaran());

        // Tambah rekod tanpa jadual, kemudian tekan Ingatkan jadual: rekod baru itu yang dihantar
        $this->post('/panel/peringatan', ['kelas' => 'Tingkatan 4 & 5', 'topik' => 'Bab 2', 'tarikh' => '2027-01-03', 'mula' => '13:05'])->assertSessionHasNoErrors();
        $this->post("/panel/kelas/{$kelas->id}/ingatkan")->assertSessionHas('success');
        $this->assertNotNull(\App\Models\PeringatanKelas::where('topik', 'Bab 2')->sole()->dihantar_pada);
        $this->assertSame(3, $hantaran());

        // Ingatkan: yang sudah dihantar pun dihantar semula
        $p = \App\Models\PeringatanKelas::where('topik', 'Bab 2')->sole();
        \App\Models\Hantaran::untuk('kelas', (string) $p->id)->update(['status' => 'dihantar']);
        $lama = \App\Models\Hantaran::untuk('kelas', (string) $p->id)->max('id');
        $this->post("/panel/peringatan/{$p->id}/ingatkan")->assertSessionHas('success');
        $this->assertGreaterThan($lama, \App\Models\Hantaran::untuk('kelas', (string) $p->id)->max('id'));
    }
}
