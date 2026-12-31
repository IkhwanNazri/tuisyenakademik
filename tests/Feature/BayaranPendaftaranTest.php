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
            'guardian_email' => 'ibu@example.test', 'guardian_mobile' => '012-345 6789',
            'password' => 'rahsia-123', 'status' => 'pending',
        ]));

        Transaction::create([
            'daftar_id' => $daftar->id, 'type' => 'registration', 'kelas' => 'Tahun 5', 'harga_kelas' => 80,
            'jumlah' => 80, 'bill_code' => 'BIL1', 'status' => 'pending', 'tarikh' => now(),
        ]);

        return $daftar;
    }

    private function hidupkanWhatsapp(int $status = 200): void
    {
        config(['whatsapp.token' => 'token-ujian', 'whatsapp.phone_number_id' => '999']);
        Http::fake([
            '*toyyibpay.com/*' => Http::response([['billpaymentStatus' => 1]]),
            'graph.facebook.com/*' => Http::response([], $status),
        ]);
    }

    private function bilWhatsapp(): int
    {
        return Http::recorded(fn ($r) => str_contains($r->url(), 'graph.facebook.com'))->count();
    }

    public function test_password_di_hash_dan_masih_boleh_login_selepas_bayar(): void
    {
        Http::fake(['*' => Http::response([['billpaymentStatus' => 1]])]);
        $daftar = $this->pendaftaran();
        $this->assertNotSame('rahsia-123', DB::table('daftars')->value('password'));

        $this->get('/toyyibpay/callback?status_id=1&billcode=BIL1')->assertRedirect('/login');

        $this->assertSame('', DB::table('daftars')->where('id', $daftar->id)->value('password'));
        $this->post('/login', ['email' => 'ibu@example.test', 'password' => 'rahsia-123']);
        $this->assertAuthenticatedAs(User::firstWhere('email', 'ibu@example.test'));
        $this->assertSame(0, $this->bilWhatsapp()); // tiada token = tiada mesej
    }

    public function test_resit_dihantar_sekali_walaupun_callback_dua_kali(): void
    {
        $this->hidupkanWhatsapp();
        $this->pendaftaran();

        $this->get('/toyyibpay/callback?status_id=1&billcode=BIL1');
        $this->post('/toyyibpay/callback', ['status' => 1, 'billcode' => 'BIL1']);

        $this->assertSame(1, $this->bilWhatsapp());
        Http::assertSent(fn ($r) => str_contains($r->url(), 'graph.facebook.com')
            && $r['to'] === '60123456789'
            && $r['template']['components'][0]['parameters'][1]['text'] === '80.00');

        $pautan = Http::recorded(fn ($r) => str_contains($r->url(), 'graph'))->first()[0]['template']['components'][0]['parameters'][4]['text'];
        $this->get($pautan)->assertOk();
    }

    public function test_whatsapp_gagal_tidak_menjejaskan_bayaran_dan_boleh_dicuba_lagi(): void
    {
        $this->hidupkanWhatsapp(500);
        $this->pendaftaran();

        $this->get('/toyyibpay/callback?status_id=1&billcode=BIL1')->assertRedirect('/login');
        $this->assertSame('success', Transaction::first()->status);

        // Cubaan seterusnya masih dibenarkan kerana yang pertama gagal
        $this->assertNull(DB::table('transactions')->value('resit_dihantar_pada'));
        $this->assertSame(1, $this->bilWhatsapp());
    }

    public function test_bayaran_palsu_tidak_menghantar_resit(): void
    {
        config(['whatsapp.token' => 't', 'whatsapp.phone_number_id' => '9']);
        Http::fake(['*' => Http::response([])]);
        $this->pendaftaran();

        $this->get('/toyyibpay/callback?status_id=1&billcode=BIL1');

        $this->assertSame('pending', Transaction::first()->status);
        $this->assertSame(0, $this->bilWhatsapp());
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
