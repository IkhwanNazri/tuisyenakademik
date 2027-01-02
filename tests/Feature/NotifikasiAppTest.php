<?php

namespace Tests\Feature;

use App\Models\Daftar;
use App\Models\Hantaran;
use App\Models\LanggananPush;
use App\Models\Pelajar;
use App\Models\PeringatanKelas;
use App\Models\User;
use App\Services\PushAuto;
use App\Services\TiadaAlamat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NotifikasiAppTest extends TestCase
{
    use RefreshDatabase;

    private const ALAMAT = 'https://fcm.googleapis.com/fcm/send/abc';

    private function langganan(string $alamat = self::ALAMAT): array
    {
        return ['endpoint' => $alamat, 'keys' => ['p256dh' => 'kunci', 'auth' => 'rahsia']];
    }

    private function pengguna(string $role, string $email): User
    {
        $u = User::factory()->create(['email' => $email]);
        $u->forceFill(['role' => $role])->save();

        return $u;
    }

    private function pelajar(string $nama, string $email): void
    {
        $wajib = [];
        foreach (Schema::getColumns('daftars') as $l) {
            if (! $l['nullable'] && $l['default'] === null && ! $l['auto_increment']) {
                $wajib[$l['name']] = 'x';
            }
        }
        $d = Daftar::forceCreate([...$wajib, 'student_name' => $nama, 'kelas' => 'Tahun 5 & 6', 'status' => 'paid', 'guardian_email' => $email]);
        Pelajar::create(['nama' => $nama, 'kelas' => 'Tahun 5 & 6', 'daftar_id' => $d->id]);
    }

    public function test_hidup_dan_mati_ikut_akaun_terakhir_pada_telefon_itu(): void
    {
        $this->postJson('/notifikasi', $this->langganan())->assertUnauthorized();

        [$a, $b] = [$this->pengguna('user', 'a@example.test'), $this->pengguna('user', 'b@example.test')];
        $this->actingAs($a)->postJson('/notifikasi', $this->langganan())->assertNoContent();
        $this->actingAs($b)->postJson('/notifikasi', $this->langganan())->assertNoContent();
        $this->assertSame([$b->id], LanggananPush::pluck('user_id')->all());

        $this->actingAs($a)->deleteJson('/notifikasi', ['endpoint' => self::ALAMAT]);
        $this->assertSame(1, LanggananPush::count());
        $this->actingAs($b)->deleteJson('/notifikasi', ['endpoint' => self::ALAMAT]);
        $this->assertSame(0, LanggananPush::count());
    }

    public function test_alamat_selain_pelayan_notification_ditolak(): void
    {
        $this->actingAs($this->pengguna('user', 'a@example.test'));

        foreach (['https://127.0.0.1/x', 'http://fcm.googleapis.com/x', 'https://fcm.googleapis.com.jahat.test/x', 'https://jahatpush.apple.com/x'] as $alamat) {
            $this->postJson('/notifikasi', $this->langganan($alamat))->assertUnprocessable();
        }
        $this->postJson('/notifikasi', $this->langganan('https://web.push.apple.com/x'))->assertNoContent();
    }

    public function test_peringatan_kelas_dihantar_ke_telefon_yang_hidup_sahaja(): void
    {
        Mail::fake();
        config(['push.awam' => 'a', 'push.rahsia' => 'b']);
        $ibu = $this->pengguna('user', 'ibu@example.test');
        $this->pelajar('Ali', $ibu->email);
        $this->pelajar('Abu', 'tiada-app@example.test');
        LanggananPush::create(['user_id' => $ibu->id, 'endpoint' => self::ALAMAT, 'cop' => LanggananPush::cop(self::ALAMAT), 'p256dh' => 'k', 'auth' => 'r']);
        $p = PeringatanKelas::create(['kelas' => 'Tahun 5 & 6', 'topik' => 'Bab 5', 'tarikh' => now()->addDay(), 'masa' => '8.00pm - 10.00pm']);

        $this->mock(PushAuto::class)->shouldReceive('hantar')->once()
            ->withArgs(fn ($telefon, $mesej) => $telefon->sole()->user_id === $ibu->id && str_contains($mesej['tajuk'], 'Ali') && str_contains($mesej['isi'], '8.00pm') && $mesej['pautan'] === $p->pautan())
            ->andThrow(new TiadaAlamat('Notification sudah dimatikan di telefon'));

        $this->actingAs($this->pengguna('admin', 'admin@example.test'))->post("/panel/peringatan/{$p->id}/hantar");

        Mail::assertSentCount(2); // email tetap sampai walaupun notification gagal
        $this->assertSame(['gagal'], Hantaran::where('saluran', 'push')->pluck('status')->all());
    }

    public function test_adik_beradik_dalam_kelas_sama_dapat_satu_notification(): void
    {
        Mail::fake();
        config(['push.awam' => 'a', 'push.rahsia' => 'b']);
        $ibu = $this->pengguna('user', 'ibu@example.test');
        $this->pelajar('Ali', $ibu->email);
        $this->pelajar('Abu', $ibu->email);
        $this->pelajar('Siti', 'lain@example.test');
        LanggananPush::create(['user_id' => $ibu->id, 'endpoint' => self::ALAMAT, 'cop' => LanggananPush::cop(self::ALAMAT), 'p256dh' => 'k', 'auth' => 'r']);
        $p = PeringatanKelas::create(['kelas' => 'Tahun 5 & 6', 'topik' => 'Bab 5', 'tarikh' => now()->addDay(), 'masa' => '8.00pm - 10.00pm']);

        $this->mock(PushAuto::class)->shouldReceive('hantar')->once()
            ->withArgs(fn ($telefon, $mesej) => $mesej['tajuk'] === 'Kelas Abu dan Ali: Bab 5');

        $this->actingAs($this->pengguna('admin', 'admin@example.test'))->post("/panel/peringatan/{$p->id}/hantar");

        $this->assertSame(['dihantar', 'dihantar'], Hantaran::where('saluran', 'push')->pluck('status')->all());
    }

    public function test_fail_app_lengkap(): void
    {
        $manifest = json_decode(file_get_contents(public_path('manifest.json')), true);
        foreach ($manifest['icons'] as $ikon) {
            [$lebar, $tinggi] = getimagesize(public_path($ikon['src']));
            $this->assertSame($ikon['sizes'], "{$lebar}x{$tinggi}");
        }
        $this->get('/login')->assertSee('manifest.json', false)->assertSee('id="splash"', false);
    }
}
