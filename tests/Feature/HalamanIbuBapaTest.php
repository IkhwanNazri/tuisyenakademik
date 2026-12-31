<?php

namespace Tests\Feature;

use App\Models\Daftar;
use App\Models\Markah;
use App\Models\Pelajar;
use App\Models\Transaction;
use App\Models\User;
use App\Services\YuranBulanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanIbuBapaTest extends TestCase
{
    use RefreshDatabase;

    private User $ibu;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ibu = User::factory()->create();
        $this->ibu->forceFill(['role' => 'user'])->save();
    }

    private function anak(string $nama): Pelajar
    {
        $wajib = [];
        foreach (\Schema::getColumns('daftars') as $lajur) {
            if (! $lajur['nullable'] && $lajur['default'] === null && ! $lajur['auto_increment']) {
                $wajib[$lajur['name']] = 'x';
            }
        }
        $daftar = Daftar::forceCreate([...$wajib, 'student_name' => $nama, 'kelas' => 'Tahun 5 & 6', 'status' => 'success']);

        // RM0: didaftar oleh admin, jadi yuran bulan ini belum termasuk
        $this->bayaran($daftar, ['type' => 'registration', 'jumlah' => 0]);

        return Pelajar::create(['nama' => $nama, 'kelas' => 'Tahun 5 & 6', 'daftar_id' => $daftar->id]);
    }

    private function bayaran(Daftar $daftar, array $ubah): Transaction
    {
        return Transaction::create([
            'user_id' => $this->ibu->id, 'daftar_id' => $daftar->id, 'type' => 'monthly', 'kelas' => 'Tahun 5 & 6',
            'harga_kelas' => 120, 'jumlah' => 120, 'status' => 'success', 'tarikh' => now(),
            'bulan' => YuranBulanan::BULAN[now()->month - 1], 'tahun' => now()->year, 'bill_code' => 'B'.uniqid(), ...$ubah,
        ]);
    }

    public function test_notis_yuran_kekal_untuk_anak_yang_belum_bayar_di_semua_halaman(): void
    {
        $ali = $this->anak('Ali');
        $this->anak('Siti');
        $this->bayaran($ali->daftar, []);
        $this->actingAs($this->ibu);

        foreach (['/dashboard', '/user/jadual', '/user/sejarah', '/profile'] as $url) {
            $this->get($url)->assertOk()->assertInertia(fn ($page) => $page->has('yuranBelum', 1)->where('yuranBelum.0.nama', 'Siti'));
        }
    }

    public function test_ujian_hanya_markah_anak_sendiri(): void
    {
        $ali = $this->anak('Ali');
        $lain = Pelajar::create(['nama' => 'Orang lain', 'kelas' => 'Tahun 5 & 6']);
        foreach ([[$ali, 'Sains', 80], [$ali, 'Matematik', 90], [$lain, 'Sains', 10]] as [$pelajar, $subjek, $markah]) {
            Markah::create(['pelajar_id' => $pelajar->id, 'subjek' => $subjek, 'ujian' => 'Ujian 1', 'markah' => $markah, 'tarikh' => now()]);
        }

        $this->actingAs($this->ibu)->get('/user/peperiksaan')->assertInertia(fn ($page) => $page
            ->component('Ujian/Index')->has('anak', 1)->where('anak.0.ujian.0.purata', 85)->has('anak.0.ujian.0.subjek', 2));
    }

    public function test_sejarah_hanya_bayaran_sendiri(): void
    {
        $ali = $this->anak('Ali');
        $this->bayaran($ali->daftar, []);
        $this->bayaran($ali->daftar, ['user_id' => User::factory()->create()->id]);

        $this->actingAs($this->ibu)->get('/user/sejarah')->assertInertia(fn ($page) => $page
            ->component('Sejarah/Index')->has('bayaran', 1)->where('bayaran.0.pelajar', 'Ali'));
    }
}
