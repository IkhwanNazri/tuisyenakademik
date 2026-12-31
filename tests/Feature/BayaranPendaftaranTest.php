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
