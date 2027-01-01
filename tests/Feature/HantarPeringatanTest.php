<?php

namespace Tests\Feature;

use App\Mail\Peringatan;
use App\Models\Daftar;
use App\Models\Hantaran;
use App\Models\Pelajar;
use App\Models\PeringatanKelas;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HantarPeringatanTest extends TestCase
{
    use RefreshDatabase;

    private const KELAS = 'Tahun 5 & 6';

    protected function setUp(): void
    {
        parent::setUp();

        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin);
        Http::preventStrayRequests();
    }

    private function pelajar(string $nama, ?string $email, string $kelas = self::KELAS, string $telefon = '012-345 6789'): Daftar
    {
        $wajib = [];
        foreach (Schema::getColumns('daftars') as $l) {
            if (! $l['nullable'] && $l['default'] === null && ! $l['auto_increment']) {
                $wajib[$l['name']] = 'x';
            }
        }

        $d = Daftar::forceCreate([...$wajib, 'student_name' => $nama, 'kelas' => $kelas, 'status' => 'paid', 'guardian_first_name' => "Ibu {$nama}", 'guardian_email' => $email ?? '', 'guardian_mobile' => $telefon]);
        Pelajar::create(['nama' => $nama, 'kelas' => $kelas, 'daftar_id' => $d->id]);
        Transaction::create(['daftar_id' => $d->id, 'type' => 'registration', 'kelas' => $kelas, 'harga_kelas' => 0, 'jumlah' => 0, 'status' => 'success', 'bill_code' => "R{$d->id}", 'tarikh' => now()->subMonths(2)]);

        return $d;
    }

    private function peringatan(array $ubah = []): PeringatanKelas
    {
        return PeringatanKelas::create(['kelas' => self::KELAS, 'topik' => 'Bab 5', 'tarikh' => now()->addDay(), 'masa' => '8.00pm - 10.00pm', ...$ubah]);
    }

    private function hidupkanWasap(): void
    {
        config(['whatsapp.token' => 'rahsia', 'whatsapp.phone_number_id' => '999']);
    }

    public function test_satu_tekan_hantar_email_kepada_semua_ibu_bapa_kelas_itu_sekali_sahaja(): void
    {
        Mail::fake();
        $this->pelajar('Ali', 'ali@example.test');
        $this->pelajar('Abu', 'abu@example.test');
        $this->pelajar('Siti', 'siti@example.test', 'Tingkatan 1');
        $p = $this->peringatan();

        $this->post("/panel/peringatan/{$p->id}/hantar")->assertSessionHas('success');
        $this->post("/panel/peringatan/{$p->id}/hantar");

        Mail::assertSent(Peringatan::class, 2);
        Mail::assertSent(Peringatan::class, fn ($m) => $m->hasTo('ali@example.test') && str_contains($m->isi['sapaan'], 'Ali'));
        $this->assertSame(2, Hantaran::where('status', 'dihantar')->count());
        $this->assertNotNull($p->fresh()->dihantar_pada);

        // Isi diubah = boleh hantar semula
        $this->put("/panel/peringatan/{$p->id}", ['kelas' => self::KELAS, 'topik' => 'Bab 6', 'tarikh' => now()->addDay()->toDateString(), 'mula' => '20:00', 'tamat' => '22:00'])->assertSessionHasNoErrors();
        $this->post("/panel/peringatan/{$p->id}/hantar");
        Mail::assertSent(Peringatan::class, 4);
    }

    public function test_email_sebenar_ada_banner_masa_dan_link(): void
    {
        $this->pelajar('Ali', 'ali@example.test');
        $p = $this->peringatan(['nota' => 'Bawa buku']);
        $this->post("/panel/peringatan/{$p->id}/hantar");

        $mesej = app('mailer')->getSymfonyTransport()->messages()->sole()->getOriginalMessage();
        foreach (['8.00pm - 10.00pm', $p->pautan(), 'Bawa buku', 'cid:'] as $teks) {
            $this->assertStringContainsString($teks, $mesej->getHtmlBody());
        }
        $this->assertCount(1, $mesej->getAttachments());
    }

    public function test_tiada_email_ditanda_gagal_tanpa_ganggu_yang_lain_dan_boleh_dicuba_semula(): void
    {
        Mail::fake();
        $abu = $this->pelajar('Abu', null);
        $this->pelajar('Ali', 'ali@example.test');
        $p = $this->peringatan();

        $this->post("/panel/peringatan/{$p->id}/hantar");
        Mail::assertSent(Peringatan::class, 1);
        $this->assertSame('Tiada email yang sah', Hantaran::firstWhere('daftar_id', $abu->id)->ralat);

        $abu->update(['guardian_email' => 'abu@example.test']);
        $this->post("/panel/peringatan/{$p->id}/hantar");
        Mail::assertSent(Peringatan::class, 2);
        $this->assertNull(Hantaran::firstWhere('daftar_id', $abu->id)->ralat);
    }

    public function test_wasap_automatik_dengan_banner_bila_token_diisi(): void
    {
        Mail::fake();
        $this->hidupkanWasap();
        Http::fake(['graph.facebook.com/*' => Http::sequence()->push(['messages' => [['id' => 'x']]])->push(['error' => ['message' => 'Nombor tidak sah']], 400)]);
        $this->pelajar('Abu', 'abu@example.test');
        $this->pelajar('Ali', 'ali@example.test');
        $p = $this->peringatan();

        $this->post("/panel/peringatan/{$p->id}/hantar");

        Http::assertSent(fn ($r) => $r['to'] === '60123456789'
            && $r['template']['name'] === 'peringatan_kelas'
            && $r['template']['components'][0]['parameters'][0]['image']['link'] === $p->pautanBanner()
            && count($r['template']['components'][1]['parameters']) === 7
            && $r['template']['components'][1]['parameters'][5]['text'] === '-');
        $this->assertSame(['dihantar', 'gagal'], Hantaran::where('saluran', 'wasap')->orderBy('id')->pluck('status')->all());
        $this->assertSame('Nombor tidak sah', Hantaran::firstWhere('status', 'gagal')->ralat);
    }

    public function test_hantar_semua_hanya_peringatan_akan_datang_yang_belum_dihantar(): void
    {
        Mail::fake();
        $this->pelajar('Ali', 'ali@example.test');
        $this->pelajar('Siti', 'siti@example.test', 'Tingkatan 1');
        $this->peringatan();
        $this->peringatan(['kelas' => 'Tingkatan 1']);
        $this->peringatan(['tarikh' => now()->subDay()]);
        $this->peringatan(['dihantar_pada' => now()]);
        $rosak = $this->peringatan(['masa' => '11.15']);

        $this->post('/panel/peringatan/hantar-semua')->assertSessionHas('success');

        Mail::assertSent(Peringatan::class, 2);
        $this->assertNull($rosak->fresh()->dihantar_pada);
    }

    public function test_peringatan_yuran_semua_hanya_kepada_yang_belum_bayar_dan_sekali_sehari(): void
    {
        Mail::fake();
        $ali = $this->pelajar('Ali', 'ali@example.test');
        $siti = $this->pelajar('Siti', 'siti@example.test');
        Transaction::create(['daftar_id' => $ali->id, 'type' => 'monthly', 'kelas' => self::KELAS, 'harga_kelas' => 999, 'jumlah' => 999, 'status' => 'success', 'bill_code' => 'M1', 'tarikh' => now(), 'bulan' => \App\Services\YuranBulanan::BULAN[now()->month - 1], 'tahun' => now()->year]);

        $this->post('/panel/pelajar/ingatkan');
        $this->post('/panel/pelajar/ingatkan', ['daftar_id' => $siti->id]);
        $this->post('/panel/pelajar/ingatkan', ['daftar_id' => $ali->id]); // sudah bayar
        Mail::assertSent(Peringatan::class, 1);
        Mail::assertSent(Peringatan::class, fn ($m) => $m->hasTo('siti@example.test') && str_contains($m->render(), 'Baki RM'));

        $this->travel(1)->days();
        $this->post('/panel/pelajar/ingatkan');
        Mail::assertSent(Peringatan::class, 2);
        $this->get('/panel/pelajar')->assertInertia(fn ($page) => $page->has('yuran.hariIni', 1)->where('yuran.hariIni.0.nama', 'Siti'));
    }

    public function test_ingatkan_seorang_boleh_dihantar_semula_selepas_seminit(): void
    {
        Mail::fake();
        $siti = $this->pelajar('Siti', 'siti@example.test');
        $tekan = fn () => $this->post('/panel/pelajar/ingatkan', ['daftar_id' => $siti->id]);

        $tekan();
        $tekan(); // tertekan dua kali
        Mail::assertSent(Peringatan::class, 1);

        $this->travel(2)->minutes();
        $tekan();
        Mail::assertSent(Peringatan::class, 2);

        $this->travel(2)->minutes();
        $this->post('/panel/pelajar/ingatkan'); // semua: kekal sekali sehari
        Mail::assertSent(Peringatan::class, 2);
    }

    public function test_peringatan_ikut_emel_baru_di_profil(): void
    {
        Mail::fake();
        $ibu = User::factory()->create(['email' => 'lama@example.test', 'role' => 'user']);
        $siti = $this->pelajar('Siti', 'lama@example.test');
        $abu = $this->pelajar('Abu', 'lain-sikit@example.test'); // akaun sama, emel pendaftaran tersasar
        $orangLain = $this->pelajar('Ali', 'ali@example.test');
        Transaction::where('daftar_id', $abu->id)->update(['user_id' => $ibu->id]);
        $admin = auth()->user();

        $this->actingAs($ibu)->patch('/profile', ['name' => 'Ibu', 'email' => 'baru@example.test'])->assertSessionHasNoErrors();

        $this->assertSame(['baru@example.test', 'baru@example.test', 'ali@example.test'], [$siti->fresh()->guardian_email, $abu->fresh()->guardian_email, $orangLain->fresh()->guardian_email]);
        $this->actingAs($admin)->post('/panel/pelajar/ingatkan', ['daftar_id' => $siti->id]);
        Mail::assertSent(Peringatan::class, fn ($m) => $m->hasTo('baru@example.test'));
    }

    public function test_di_laptop_email_tidak_pergi_kepada_ibu_bapa(): void
    {
        Mail::fake();
        $this->app['env'] = 'local';
        config(['pusat.emel_ujian' => 'ujian@example.test']);
        $this->pelajar('Ali', 'ali@example.test');
        $p = $this->peringatan();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)->post("/panel/peringatan/{$p->id}/hantar");
        Mail::assertSent(Peringatan::class, fn ($m) => $m->hasTo('ujian@example.test') && ! $m->hasTo('ali@example.test'));
    }

    public function test_ibu_bapa_tidak_boleh_menghantar(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->create()->forceFill(['role' => 'user']));
        $this->post('/panel/pelajar/ingatkan')->assertRedirect();
        $this->post('/panel/peringatan/hantar-semua')->assertRedirect();
        Mail::assertNothingSent();
    }
}
