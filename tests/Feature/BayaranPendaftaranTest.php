<?php

namespace Tests\Feature;

use App\Models\Daftar;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BayaranPendaftaranTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['pakej.pilih_bebas' => false]);
    }

    private function pendaftaran(): Daftar
    {
        $wajib = [];
        foreach (\Schema::getColumns('daftars') as $lajur) {
            if (! $lajur['nullable'] && $lajur['default'] === null && ! $lajur['auto_increment']) {
                $wajib[$lajur['name']] = 'x';
            }
        }

        $daftar = Daftar::forceCreate(array_merge($wajib, [
            'student_name' => 'Anak Ujian', 'kelas' => 'Tahun 5', 'guardian_first_name' => 'Ibu Ujian',
            'guardian_ic' => '850102101234', 'guardian_email' => 'ibu@example.test', 'guardian_mobile' => '012-345 6789',
            'password' => 'rahsia-123', 'status' => 'pending',
        ]));

        Transaction::create([
            'daftar_id' => $daftar->id, 'type' => 'registration', 'kelas' => 'Tahun 5', 'harga_kelas' => 80,
            'jumlah' => 80, 'bill_code' => 'BIL1', 'status' => 'pending', 'tarikh' => now(),
        ]);

        return $daftar;
    }

    public function test_password_di_hash_dan_masih_boleh_login_selepas_bayar(): void
    {
        Http::fake(['*' => Http::response([['billpaymentStatus' => 1]])]);
        $daftar = $this->pendaftaran();
        $this->assertNotSame('rahsia-123', DB::table('daftars')->value('password'));

        $this->get('/toyyibpay/callback?status_id=1&billcode=BIL1')->assertRedirectContains('/bayaran-berjaya/');

        $this->assertSame('', DB::table('daftars')->where('id', $daftar->id)->value('password'));
        $this->post('/login', ['ic' => '850102-10-1234', 'password' => 'rahsia-123']);
        $this->assertAuthenticatedAs(User::firstWhere('email', 'ibu@example.test'));
    }

    public function test_akaun_tetap_dibuka_jika_ic_sudah_dipakai_semasa_menunggu_bayaran(): void
    {
        Http::fake(['*' => Http::response([['billpaymentStatus' => 1]])]);
        $this->pendaftaran();
        User::factory()->create(['ic' => '850102101234']);

        $this->get('/toyyibpay/callback?status_id=1&billcode=BIL1')->assertRedirectContains('/bayaran-berjaya/');

        $this->assertNull(User::firstWhere('email', 'ibu@example.test')->ic);
    }

    public function test_page_berjaya_ada_link_resit_yang_boleh_dibuka(): void
    {
        Http::fake(['*' => Http::response([['billpaymentStatus' => 1]])]);
        $this->pendaftaran();

        $page = $this->get('/toyyibpay/callback?status_id=1&billcode=BIL1')->headers->get('Location');
        $this->withoutVite()->get($page)->assertOk()->assertInertia(fn ($p) => $p
            ->component('Bayaran/Berjaya', false)
            ->where('jumlah', 80)
            ->where('pautanWasap', fn ($pautan) => str_starts_with($pautan, 'https://wa.me/?text=')));

        $this->get(app(\App\Services\MesejWasap::class)->pautanResit(Transaction::first()))->assertOk();
        $this->get('/bayaran-berjaya/1')->assertForbidden(); // tanpa tandatangan
    }

    public function test_bayaran_palsu_ditolak(): void
    {
        Http::fake(['*' => Http::response([])]);
        $this->pendaftaran();

        $this->get('/toyyibpay/callback?status_id=1&billcode=BIL1')->assertRedirect('/daftar');

        $this->assertSame('pending', Transaction::first()->status);
    }

    public function test_bot_dan_pilihan_kelas(): void
    {
        $this->get('/')->assertOk()->assertSee('id="bot-kelas"', false)->assertSee('Tahun 5 \u0026 6', false);
        $this->withoutVite();
        $this->get('/daftar?kelas='.urlencode('Tahun 5 & 6'))->assertInertia(fn ($p) => $p->where('kelasDipilih', 'Tahun 5 & 6'));
        $this->get('/daftar?kelas=TiadaKelas')->assertInertia(fn ($p) => $p->where('kelasDipilih', ''));
    }

    public function test_kelas_ujian_dimatikan_semasa_live(): void
    {
        $this->withoutVite();
        preg_match('~/daftar/ujian\S+~', rawurldecode(app(\App\Services\MesejWasap::class)->ujianBayaran()), $padanan);
        $this->get($padanan[0])->assertRedirect('/daftar')->assertSessionHas('error');
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/panel/pendaftaran')
            ->assertInertia(fn ($p) => $p->where('ujian', null));
    }

    public function test_kelas_ujian_hanya_melalui_link_admin(): void
    {
        config(['pakej.ujian.aktif' => true]);
        $this->withoutVite();
        \Tarsoft\Toyyibpay\ToyyibpayFacade::shouldReceive('createBill')->once()
            ->withArgs(fn ($kategori, $bil) => $bil->billAmount === 100)
            ->andReturn([(object) ['BillCode' => 'UJI1']]);
        \Tarsoft\Toyyibpay\ToyyibpayFacade::shouldReceive('billPaymentLink')->andReturn('https://bayar.test/UJI1');
        Http::fake(['*' => Http::response([['billpaymentStatus' => 1]])]);
        $borang = [
            'kelas' => 'Kelas Ujian', 'student_name' => 'Anak Ujian', 'umur' => '10', 'gender' => 'Lelaki', 'alamat' => 'Jalan 1',
            'guardian_first_name' => 'Client', 'guardian_ic' => '850102101234', 'guardian_email' => 'client@example.test',
            'guardian_mobile' => '0123456789', 'password' => 'rahsia-123', 'password_confirmation' => 'rahsia-123',
        ];
        $biasa = count(config('pakej.kelas'));

        // Orang awam: tiada kad, dan tidak boleh dipaksa melalui borang atau link palsu
        $this->get('/daftar?kelas=Kelas+Ujian')->assertInertia(fn ($p) => $p->has('senaraiKelas', $biasa)->where('kelasDipilih', ''));
        $this->post('/daftar', $borang)->assertSessionHasErrors('harga_kelas');
        $this->get('/daftar/ujian?expires=9999999999&signature=palsu')->assertRedirect('/daftar')->assertSessionHas('error');
        $this->get('/daftar')->assertInertia(fn ($p) => $p->has('senaraiKelas', $biasa));

        // Link daripada mesej admin, dibuka dengan www
        preg_match('~/daftar/ujian\S+~', rawurldecode(app(\App\Services\MesejWasap::class)->ujianBayaran()), $padanan);
        $this->get('http://www.contoh.test'.$padanan[0])->assertRedirect();
        $this->get('/daftar?kelas=Kelas+Ujian')->assertInertia(fn ($p) => $p->has('senaraiKelas', $biasa + 1)->where('kelasDipilih', 'Kelas Ujian'));
        $this->post('/daftar', $borang)->assertRedirect('https://bayar.test/UJI1');
        $this->get('/toyyibpay/callback?status_id=1&billcode=UJI1')->assertRedirectContains('/bayaran-berjaya/');

        // Akaun terbuka, dan yuran bulan lain juga RM1
        $user = User::firstWhere('email', 'client@example.test');
        $anak = app(\App\Services\YuranBulanan::class)->senaraiAnak($user)->first();
        $this->assertEquals(1, $anak['yuran']);
        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->get('/user/bayaran')->assertOk();
        $this->get('/user/jadual')->assertOk();
        $this->get('/user/prestasi')->assertOk();

        // Link mati selepas 7 hari
        $this->travel(8)->days();
        $this->get('/daftar')->assertInertia(fn ($p) => $p->has('senaraiKelas', $biasa));
        $this->get($padanan[0])->assertSessionHas('error');
    }

    private function borang(array $ubah = []): array
    {
        return [
            'kelas' => 'Tingkatan 1', 'student_name' => 'Anak Ujian', 'umur' => '13', 'gender' => 'Lelaki', 'alamat' => 'Jalan 1',
            'guardian_first_name' => 'Ibu', 'guardian_ic' => '850102101234', 'guardian_email' => 'ibu@example.test',
            'guardian_mobile' => '0123456789', 'password' => 'rahsia-123', 'password_confirmation' => 'rahsia-123', ...$ubah,
        ];
    }

    private function bilDijangka(int $sen): void
    {
        \Tarsoft\Toyyibpay\ToyyibpayFacade::shouldReceive('createBill')->once()
            ->withArgs(fn ($kategori, $bil) => $bil->billAmount === $sen)
            ->andReturn([(object) ['BillCode' => 'BARU1']]);
        \Tarsoft\Toyyibpay\ToyyibpayFacade::shouldReceive('billPaymentLink')->andReturn('https://bayar.test/BARU1');
        Http::fake(['*' => Http::response([['billpaymentStatus' => 1]])]);
    }

    /** Yuran bulan pertama selepas bayaran pendaftaran disahkan. */
    private function bakiBulanIni(): float
    {
        $this->get('/toyyibpay/callback?status_id=1&billcode=BARU1')->assertRedirectContains('/bayaran-berjaya/');

        return app(\App\Services\YuranBulanan::class)->semakBulanIni(Daftar::first()->id)['baki'];
    }

    public function test_pelajar_lama_bayar_modul_dan_yuran_tanpa_pendaftaran(): void
    {
        $this->bilDijangka(16000);
        $this->post('/daftar', $this->borang(['bayaran' => 'lama']))->assertRedirect('https://bayar.test/BARU1');

        $this->assertEquals(0, $this->bakiBulanIni());
        $this->assertDatabaseHas('pelajars', ['nama' => 'Anak Ujian']);
    }

    public function test_bayaran_penuh_termasuk_yuran_bulan_pertama(): void
    {
        $this->bilDijangka(19000);
        $this->post('/daftar', $this->borang())->assertRedirect('https://bayar.test/BARU1');

        $this->assertEquals(0, $this->bakiBulanIni());
    }

    public function test_pilih_bebas_simpan_subjek_yang_dipilih_sahaja(): void
    {
        config(['pakej.pilih_bebas' => true]);
        $this->bilDijangka(25000);
        $borang = $this->borang(['kelas' => 'Tahun 5 & 6', 'tingkatan' => 'Tahun 5']);

        $this->post('/daftar', $borang)->assertSessionHasErrors(['subjek' => 'Sila pilih sekurang-kurangnya 1 subjek.']);
        $this->post('/daftar', [...$borang, 'subjek' => ['Sejarah']])->assertSessionHasErrors('subjek.0');
        $this->post('/daftar', [...$borang, 'subjek' => ['Matematik']])->assertRedirect('https://bayar.test/BARU1');

        $this->assertSame('Matematik', Daftar::first()->subjek);
    }

    public function test_semua_pelajar_ambil_semua_subjek(): void
    {
        $this->bilDijangka(20000);
        $this->post('/daftar', $this->borang(['kelas' => 'Tahun 3 & 4', 'tingkatan' => 'Tahun 4', 'bayaran' => 'lama']))->assertRedirect('https://bayar.test/BARU1');

        $this->assertNull(Daftar::first()->subjek);
    }

    public function test_kelas_dengan_pilih_subjek_mesti_pilih_ikut_bilangan(): void
    {
        // Kelas harga tetap yang minta pilih dua subjek
        config(['pakej.kelas.5' => [...\Illuminate\Support\Arr::except(config('pakej.kelas.5'), 'harga_subjek'), 'pilih_subjek' => 2, 'jumlah' => 230]]);
        $this->bilDijangka(23000);
        $borang = $this->borang(['kelas' => 'Tingkatan 4 & 5', 'tingkatan' => 'Tingkatan 4']);

        $this->post('/daftar', $borang)->assertSessionHasErrors(['subjek' => 'Sila pilih 2 subjek.']);
        $this->post('/daftar', [...$borang, 'subjek' => ['Sejarah']])->assertSessionHasErrors('subjek');
        $this->post('/daftar', [...$borang, 'subjek' => ['Sejarah', 'Sains']])->assertSessionHasErrors('subjek.1');
        $this->post('/daftar', [...$borang, 'subjek' => ['Sejarah', 'Matematik']])->assertRedirect('https://bayar.test/BARU1');

        $this->assertSame('Sejarah, Matematik', Daftar::first()->subjek);
    }

    public function test_tingkatan_45_bayar_ikut_subjek(): void
    {
        $this->bilDijangka(23000); // 30 daftar + 100 modul + 2 subjek x 50
        $borang = $this->borang(['kelas' => 'Tingkatan 4 & 5']);

        $this->post('/daftar', $borang)->assertSessionHasErrors(['subjek', 'tingkatan']);
        $this->post('/daftar', [...$borang, 'tingkatan' => 'Tingkatan 5', 'subjek' => ['Sejarah', 'Matematik']])->assertRedirect('https://bayar.test/BARU1');
        $this->assertSame('Tingkatan 5', Daftar::first()->tingkatan);

        $this->assertSame('baru', Daftar::first()->jenisPelajar());
    }

    public function test_kelas_gabungan_mesti_pilih_tahun(): void
    {
        $this->bilDijangka(23000);
        $borang = $this->borang(['kelas' => 'Tahun 3 & 4']);

        $this->post('/daftar', $borang)->assertSessionHasErrors(['tingkatan' => 'Sila pilih Tahun 3 atau Tahun 4.']);
        $this->post('/daftar', [...$borang, 'tingkatan' => 'Tahun 3'])->assertRedirect('https://bayar.test/BARU1');
        $this->assertSame('Tahun 3', Daftar::first()->tingkatan);
    }

    public function test_bayar_separuh_dahulu_kemudian_jelaskan_baki(): void
    {
        $this->bilDijangka(10000); // RM100 daripada RM190
        $borang = $this->borang(['cara' => 'sebahagian']);

        $this->post('/daftar', [...$borang, 'amaun' => 94])->assertSessionHasErrors('amaun');
        $this->post('/daftar', [...$borang, 'amaun' => 191])->assertSessionHasErrors('amaun');
        $this->post('/daftar', [...$borang, 'amaun' => 100])->assertRedirect('https://bayar.test/BARU1');

        // Yuran bulan pertama tidak ditagih dua kali
        $this->assertEquals(0, $this->bakiBulanIni());

        $yuran = app(\App\Services\YuranBulanan::class);
        $daftar = Daftar::first();
        $this->assertEquals(90, $yuran->bakiPendaftaran($daftar->id));

        $user = User::firstWhere('email', 'ibu@example.test');
        $user->update(['email' => 'baru@example.test']);
        \Tarsoft\Toyyibpay\ToyyibpayFacade::swap(new class {
            public function createBill($kategori, $bil): array { return [(object) ['BillCode' => 'BAKI1']]; }
            public function billPaymentLink($kod): string { return 'https://bayar.test/'.$kod; }
        });
        $bayar = ['type' => 'registration', 'daftar_id' => $daftar->id];

        $this->actingAs($user)->post('/pay-yuran', [...$bayar, 'amount' => 91])->assertSessionHas('error');
        $this->post('/pay-yuran', [...$bayar, 'amount' => 90])->assertRedirect('https://bayar.test/BAKI1');
        $this->get('/toyyibpay/callback?status_id=1&billcode=BAKI1')->assertRedirectContains('/bayaran-berjaya/');

        $this->assertEquals(0, $yuran->bakiPendaftaran($daftar->id));
        $this->assertSame(1, User::where('role', 'user')->count()); // tiada akaun kedua
        $this->get(app(\App\Services\MesejWasap::class)->pautanResit(Transaction::first()))->assertOk();
    }

    public function test_buka_akaun_tanpa_bayaran_guna_password_borang(): void
    {
        $daftar = $this->pendaftaran();

        $this->actingAs(User::factory()->create(['role' => 'admin']))->post("/panel/pendaftaran/{$daftar->id}/akaun")->assertSessionHas('success');
        auth()->logout();

        $this->post('/login', ['ic' => '850102-10-1234', 'password' => 'rahsia-123']);
        $this->assertAuthenticatedAs(User::firstWhere('email', 'ibu@example.test'));
    }

    public function test_admin_buka_akaun_perlu_bayar(): void
    {
        $daftar = $this->pendaftaran();
        Transaction::query()->delete();
        $daftar->update(['kelas' => 'Tahun 5 & 6', 'harga_kelas' => 250]);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->post("/panel/pendaftaran/{$daftar->id}/akaun", ['perlu_bayar' => true])->assertSessionHas('success');

        $yuran = app(\App\Services\YuranBulanan::class);
        $this->assertEquals(250, $yuran->bakiPendaftaran($daftar->id));
        $this->assertEquals(0, $yuran->semakBulanIni($daftar->id)['baki']); // tidak ditagih dua kali
        $this->assertSame('pending', $daftar->fresh()->status);

        \Tarsoft\Toyyibpay\ToyyibpayFacade::swap(new class {
            public function createBill($kategori, $bil): array { return [(object) ['BillCode' => 'KAUNTER1']]; }
            public function billPaymentLink($kod): string { return 'https://bayar.test/'.$kod; }
        });
        Http::fake(['*' => Http::response([['billpaymentStatus' => 1]])]);

        $this->actingAs(User::firstWhere('email', 'ibu@example.test'))
            ->post('/pay-yuran', ['type' => 'registration', 'daftar_id' => $daftar->id, 'amount' => 250])
            ->assertRedirect('https://bayar.test/KAUNTER1');
        $this->get('/toyyibpay/callback?status_id=1&billcode=KAUNTER1')->assertRedirectContains('/bayaran-berjaya/');

        $this->assertEquals(0, $yuran->bakiPendaftaran($daftar->id));
        $this->assertSame('paid', $daftar->fresh()->status);
    }

    public function test_walk_in_bayar_di_kaunter_kemudian_tetapkan_password(): void
    {
        $this->withoutVite();
        $this->actingAs($admin = User::factory()->create(['role' => 'admin']));

        $this->post('/panel/pendaftaran', [
            'student_name' => 'Walk In', 'gender' => 'Lelaki', 'kelas' => 'Tahun 5 & 6', 'tingkatan' => 'Tahun 6', 'harga_kelas' => 250,
            'alamat' => 'Jalan 1', 'guardian_first_name' => 'Ayah', 'guardian_ic' => '800101105555', 'guardian_email' => 'ayah@example.test',
            'guardian_mobile' => '0123456789', 'status' => 'pending', 'bayar_jumlah' => 100, 'bayar_untuk' => 'registration',
        ])->assertSessionHasNoErrors();
        $daftar = Daftar::first();
        $this->assertStringStartsWith("TUNAI-A{$admin->id}-", Transaction::first()->bill_code);

        $pautan = $this->post("/panel/pendaftaran/{$daftar->id}/akaun")->getSession()->get('pautanAkaun');
        $this->assertEquals(150, app(\App\Services\YuranBulanan::class)->bakiPendaftaran($daftar->id));
        $this->assertNotNull(Transaction::first()->user_id);

        // Ibu bapa buka link WhatsApp, tetapkan password, kemudian log masuk guna No. IC
        auth()->logout();
        preg_match('~https?://\S+/akaun/\S+~', rawurldecode($pautan), $padanan);
        $borang = $this->get($padanan[0])->headers->get('Location');
        $this->get($borang)->assertOk();
        preg_match('~([0-9a-f]{64})~', $borang, $token);
        $this->post('/admin/password-reset/reset', [
            'token' => $token[1], 'email' => 'ayah@example.test', 'password' => 'password-baru-1', 'password_confirmation' => 'password-baru-1',
        ])->assertSessionHasNoErrors()->assertRedirect('/login');

        $this->post('/login', ['ic' => '800101-10-5555', 'password' => 'password-baru-1']);
        $this->assertAuthenticatedAs(User::firstWhere('email', 'ayah@example.test'));
    }

    public function test_walk_in_bayar_semua(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))->post('/panel/pendaftaran', [
            'student_name' => 'Walk In', 'gender' => 'Lelaki', 'kelas' => 'Tingkatan 1', 'harga_kelas' => 190,
            'alamat' => 'Jalan 1', 'guardian_first_name' => 'Ayah', 'guardian_email' => 'ayah@example.test',
            'guardian_mobile' => '0123456789', 'status' => 'pending', 'bayar_jumlah' => '', 'bayar_untuk' => 'semua',
        ])->assertSessionHasNoErrors();
        $this->post('/panel/pendaftaran/'.Daftar::first()->id.'/akaun');

        $this->assertEquals(190, Transaction::first()->jumlah);
        $this->assertEquals(0, app(\App\Services\YuranBulanan::class)->bakiPendaftaran(Daftar::first()->id));
    }

    public function test_admin_tanda_pelajar_berhenti(): void
    {
        $this->bilDijangka(19000);
        $this->post('/daftar', $this->borang());
        $this->get('/toyyibpay/callback?status_id=1&billcode=BARU1');
        $pelajar = \App\Models\Pelajar::first();
        $yuran = app(\App\Services\YuranBulanan::class);
        $ibu = User::firstWhere('email', 'ibu@example.test');

        // Ibu bapa tidak boleh tekan
        $this->actingAs($ibu)->post("/panel/pelajar/{$pelajar->id}/berhenti", ['berhenti' => true]);
        $this->assertNull(Daftar::first()->berhenti_pada);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->post("/panel/pelajar/{$pelajar->id}/berhenti", ['berhenti' => true])->assertSessionHas('success');

        $this->travel(2)->months();
        $this->assertEquals(0, $yuran->semakBulanIni(Daftar::first()->id)['baki']);
        $this->assertCount(0, $yuran->tertunggakBulanIni($ibu));
        $this->assertSame(0, \App\Models\Pelajar::aktif()->count());
        $this->postJson('/panel/imbas-qr', ['id' => $pelajar->id])->assertForbidden();

        $this->post("/panel/pelajar/{$pelajar->id}/berhenti", ['berhenti' => false]);
        $this->assertEquals(80, $yuran->semakBulanIni(Daftar::first()->id)['baki']);
        $this->assertSame(1, \App\Models\Pelajar::aktif()->count());
    }

    public function test_peringatan_yuran_automatik_setiap_bulan(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $this->bilDijangka(19000);
        $this->post('/daftar', $this->borang());
        $this->get('/toyyibpay/callback?status_id=1&billcode=BARU1');

        // Bulan pertama sudah dibayar: tiada peringatan
        $this->artisan('yuran:ingatkan')->expectsOutput('0 peringatan yuran dihantar')->assertOk();

        $this->travel(1)->months();
        $this->artisan('yuran:ingatkan')->assertOk();
        $this->assertTrue(\App\Models\Hantaran::where('jenis', 'yuran')->exists());

        $this->assertTrue(collect(app(\Illuminate\Console\Scheduling\Schedule::class)->events())
            ->contains(fn ($e) => str_contains($e->command ?? $e->description ?? '', 'yuran')));
    }

    public function test_info_kelas_untuk_whatsapp_dan_linknya(): void
    {
        $this->withoutVite();
        foreach (config('pakej.kelas') as $kelas) {
            $this->assertSame($kelas['hari'], array_keys($kelas['jadual']));
            $teks = app(\App\Services\MesejWasap::class)->infoKelas($kelas);
            preg_match('~https?://\S+~', $teks, $pautan);
            $this->get($pautan[0])->assertInertia(fn ($p) => $p->where('kelasDipilih', $kelas['nama']));
        }

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/panel/pendaftaran')->assertOk()
            ->assertInertia(fn ($p) => $p->has('infoKelas', 6)->where('infoKelas.2.teks', fn ($t) => str_contains($t, "Khamis : BI & SN\nJumaat : BM & MT")));
    }

    public function test_migration_membersihkan_password_lama(): void
    {
        $this->pendaftaran();
        $this->pendaftaran();
        DB::table('daftars')->where('id', 1)->update(['password' => 'lama-1']);
        DB::table('daftars')->where('id', 2)->update(['password' => 'lama-2', 'guardian_email' => 'ada@example.test']);
        User::factory()->create(['email' => 'ada@example.test']);

        (require database_path('migrations/2026_12_31_000003_hash_password_lama_daftars.php'))->up();

        $this->assertTrue(password_verify('lama-1', DB::table('daftars')->where('id', 1)->value('password')));
        $this->assertSame('', DB::table('daftars')->where('id', 2)->value('password'));
    }
}
