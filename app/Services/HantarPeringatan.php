<?php

namespace App\Services;

use App\Mail\Peringatan;
use App\Models\Daftar;
use App\Models\Hantaran;
use App\Models\LanggananPush;
use App\Models\Pelajar;
use App\Models\PeringatanKelas;
use App\Models\Transaction;
use App\Models\User;
use Closure;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/**
 * Hantar peringatan kepada ramai ibu bapa sekali gus: email, notification app kepada yang menghidupkannya,
 * dan WhatsApp jika config/whatsapp.php diisi.
 *
 * Penghantaran berjalan selepas admin dapat jawapan, jadi tidak perlu queue worker.
 * Orang yang sudah menerima tidak dihantar lagi; tekan semula hanya mencuba yang gagal.
 */
class HantarPeringatan
{
    // Server email mati: jangan tunggu satu demi satu
    private const HAD_GAGAL_BERTURUT = 3;

    public function __construct(private BannerPeringatan $banner, private WasapAuto $wasap, private PushAuto $push) {}

    /** @return int bilangan mesej yang akan dihantar */
    public function kelas(PeringatanKelas $p): int
    {
        $pelajar = $this->pelajarKelas($p->kelas)->keyBy('daftar_id');
        $banner = null; // dilukis sekali untuk semua

        // Adik-beradik dalam kelas yang sama: satu notification dengan semua nama anak akaun itu
        $telefonKelas = PushAuto::aktif() ? $this->telefonIkutDaftar($pelajar->map->daftar) : collect();
        $namaAnak = fn (int $akaun) => $pelajar
            ->filter(fn (Pelajar $a) => ($telefonKelas[$a->daftar_id] ?? collect())->contains('user_id', $akaun))
            ->pluck('nama')->join(', ', ' dan ');
        $sudahDapat = [];

        return $this->mula('kelas', (string) $p->id, $pelajar->map->daftar, [
            'emel' => function (Daftar $d) use ($p, $pelajar, &$banner) {
                $this->emel($d, new Peringatan([
                    'tajuk' => "Peringatan kelas: {$p->kelas}, {$p->tarikhPenuh()}",
                    'sapaan' => "Salam {$d->guardian_first_name}. Ini peringatan kelas untuk {$pelajar[$d->id]->nama}.",
                    'besar' => "{$p->kelas}: {$p->topik}",
                    'baris' => [$p->tarikhPenuh(), $p->masa],
                    'nota' => $p->nota,
                    'butang' => 'Lihat maklumat kelas',
                    'pautan' => $p->pautan(),
                ], $banner ??= $this->banner->jpeg($p)));
            },
            'wasap' => fn (Daftar $d) => $this->wasap->hantar($this->telefon($d), config('whatsapp.template_kelas'), [
                $d->guardian_first_name, $pelajar[$d->id]->nama, "{$p->kelas}: {$p->topik}", $p->tarikhPenuh(), $p->masa, $p->nota, $p->pautan(),
            ], $p->pautanBanner()),
            'push' => function (Daftar $d, Collection $telefon) use ($p, $namaAnak, &$sudahDapat) {
                $sampai = false;
                $ralat = null;

                foreach ($telefon->groupBy('user_id') as $akaun => $telefonAkaun) {
                    if (isset($sudahDapat[$akaun])) {
                        $sampai = true;

                        continue;
                    }

                    $mesej = [
                        'tajuk' => "Kelas {$namaAnak($akaun)}: {$p->topik}",
                        'isi' => "{$p->tarikhPenuh()}, {$p->masa}".($p->nota ? "\n{$p->nota}" : ''),
                        'pautan' => $p->pautan(),
                        'gambar' => $p->pautanBanner(),
                        'tag' => "kelas-{$p->id}",
                    ];

                    try {
                        $this->push->hantar($telefonAkaun, $mesej);
                        $sudahDapat[$akaun] = $sampai = true;
                    } catch (Throwable $e) {
                        $ralat = $e;
                    }
                }

                // Satu akaun dapat sudah memadai
                if (! $sampai && $ralat) {
                    throw $ralat;
                }
            },
        ]);
    }

    /**
     * Yuran bulan ini yang masih berbaki. Setiap pelajar paling banyak sekali sehari.
     *
     * @param  Collection  $status  hasil YuranBulanan::semuaBulanIni() atau semakBulanIni()
     */
    public function yuran(Collection $status): int
    {
        $status = $status->where('baki', '>', 0)->keyBy('daftar_id');
        $bulan = fn (Daftar $d) => "{$status[$d->id]['bulan']} {$status[$d->id]['tahun']}";
        $baki = fn (Daftar $d) => number_format($status[$d->id]['baki'], 2);

        return $this->mula('yuran', self::rujukanYuran(), Daftar::findMany($status->keys()), [
            'emel' => fn (Daftar $d) => $this->emel($d, new Peringatan([
                'tajuk' => "Peringatan yuran {$bulan($d)}: {$status[$d->id]['nama']}",
                'sapaan' => "Salam {$d->guardian_first_name}. Yuran {$bulan($d)} untuk {$status[$d->id]['nama']} belum selesai.",
                'besar' => "Baki RM {$baki($d)}",
                'baris' => [$status[$d->id]['kelas']],
                'nota' => 'Abaikan email ini jika sudah bayar. Terima kasih.',
                'butang' => 'Bayar sekarang',
                'pautan' => route('login'),
            ])),
            'wasap' => fn (Daftar $d) => $this->wasap->hantar($this->telefon($d), config('whatsapp.template_yuran'), [
                $d->guardian_first_name, $bulan($d), $status[$d->id]['nama'], $baki($d), route('login'),
            ]),
            'push' => fn (Daftar $d, Collection $telefon) => $this->push->hantar($telefon, [
                'tajuk' => "Yuran {$bulan($d)}: baki RM {$baki($d)}",
                'isi' => "Untuk {$status[$d->id]['nama']}. Tekan untuk bayar.",
                'pautan' => url('/user/bayaran'),
                'tag' => "yuran-{$d->id}",
            ]),
        ]);
    }

    public static function rujukanYuran(): string
    {
        return now()->toDateString();
    }

    public function pelajarKelas(string $kelas): Collection
    {
        return Pelajar::aktif()->with('daftar')->where('kelas', $kelas)->whereHas('daftar')->orderBy('nama')->get();
    }

    /** Semasa test di laptop semua email pergi ke satu alamat, bukan kepada ibu bapa. */
    public static function emelUjian(): ?string
    {
        return app()->isLocal() ? (config('pusat.emel_ujian') ?: config('mail.from.address')) : null;
    }

    public static function saluran(): array
    {
        return WasapAuto::aktif() ? ['emel', 'wasap'] : ['emel'];
    }

    /** @param array<string, Closure> $cara cara menghantar bagi setiap saluran */
    private function mula(string $jenis, string $rujukan, Collection $daftar, array $cara): int
    {
        $caraPush = $cara['push'];
        $lama = Hantaran::untuk($jenis, $rujukan)->get()->keyBy(fn (Hantaran $h) => "{$h->daftar_id}-{$h->saluran}");
        $senarai = collect();
        $telefon = PushAuto::aktif() ? $this->telefonIkutDaftar($daftar) : collect();
        $sasaran = [...array_fill_keys(self::saluran(), $daftar), 'push' => $daftar->filter(fn (Daftar $d) => $telefon->has($d->id))];
        $cara['push'] = fn (Daftar $d) => $caraPush($d, $telefon[$d->id]);

        foreach ($sasaran as $saluran => $penerima) {
            foreach ($penerima as $d) {
                if ($lama->get("{$d->id}-{$saluran}")?->selesaiAtauBerjalan()) {
                    continue;
                }

                $h = Hantaran::updateOrCreate(
                    ['jenis' => $jenis, 'rujukan' => $rujukan, 'daftar_id' => $d->id, 'saluran' => $saluran],
                    ['status' => Hantaran::MENUNGGU, 'ralat' => null],
                );
                $h->touch(); // baris lama yang tersangkut: kira 10 minit dari sekarang
                $senarai->push($h->setRelation('daftar', $d));
            }
        }

        if ($senarai->isNotEmpty()) {
            defer(fn () => $this->hantarSemua($senarai, $cara));
        }

        return $senarai->count();
    }

    /** Telefon yang menghidupkan notification bagi setiap pendaftaran. Akaun dicari melalui bayaran dan email. */
    private function telefonIkutDaftar(Collection $daftar): Collection
    {
        $bayaran = Transaction::whereIn('daftar_id', $daftar->pluck('id'))->whereNotNull('user_id')->get(['daftar_id', 'user_id'])->groupBy('daftar_id');
        $email = User::whereIn('email', $daftar->pluck('guardian_email')->filter())->pluck('id', 'email');
        $telefon = LanggananPush::all()->groupBy('user_id');

        return $daftar->keyBy('id')
            ->map(fn (Daftar $d) => ($bayaran[$d->id] ?? collect())->pluck('user_id')
                ->push($email[$d->guardian_email] ?? null)
                ->filter()->unique()
                ->flatMap(fn (int $id) => $telefon[$id] ?? []))
            ->filter->isNotEmpty();
    }

    private function hantarSemua(Collection $senarai, array $cara): void
    {
        ignore_user_abort(true);
        set_time_limit(0);

        foreach ($senarai->groupBy('saluran') as $saluran => $kumpulan) {
            $berturut = 0;
            $ralat = '';

            foreach ($kumpulan as $h) {
                if ($berturut >= self::HAD_GAGAL_BERTURUT) {
                    $h->update(['status' => Hantaran::GAGAL, 'ralat' => $ralat]);

                    continue;
                }

                try {
                    $cara[$saluran]($h->daftar);
                    $h->update(['status' => Hantaran::DIHANTAR]);
                    $berturut = 0;
                } catch (TiadaAlamat $e) {
                    $h->update(['status' => Hantaran::GAGAL, 'ralat' => $e->getMessage()]);
                } catch (Throwable $e) {
                    $berturut++;
                    $ralat = $this->sebab($e);
                    $h->update(['status' => Hantaran::GAGAL, 'ralat' => $ralat]);
                    Log::error("Peringatan {$saluran} gagal", ['hantaran' => $h->id, 'ralat' => $e->getMessage()]);
                }
            }
        }
    }

    /** Ayat yang admin faham. Ralat penuh ada dalam log. */
    private function sebab(Throwable $e): string
    {
        return match (true) {
            str_contains($e->getMessage(), 'Failed to authenticate') => 'Email pusat tidak dapat login. Semak MAIL_PASSWORD (App Password Gmail)',
            str_contains($e->getMessage(), 'Connection could not be established') => 'Server email tidak dapat dihubungi. Cuba lagi sebentar',
            default => Str::limit($e->getMessage(), 200),
        };
    }

    private function emel(Daftar $d, Peringatan $mesej): void
    {
        $alamat = trim((string) $d->guardian_email);

        if (! filter_var($alamat, FILTER_VALIDATE_EMAIL)) {
            throw new TiadaAlamat('Tiada email yang sah');
        }

        Mail::to(self::emelUjian() ?? $alamat)->send($mesej);
    }

    private function telefon(Daftar $d): string
    {
        if (strlen(preg_replace('/\D/', '', (string) $d->guardian_mobile)) < 9) {
            throw new TiadaAlamat('Tiada nombor telefon yang sah');
        }

        return $d->guardian_mobile;
    }
}
