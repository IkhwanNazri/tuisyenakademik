<?php

namespace App\Services;

use App\Models\PeringatanKelas;
use GdImage;
use Illuminate\Support\Facades\Storage;

/**
 * Banner 1200x630 untuk thumbnail WhatsApp.
 * Admin muat naik gambar = gambar itu dipotong muat. Tiada gambar = banner dilukis di sini.
 */
class BannerPeringatan
{
    private const LEBAR = 1200;

    private const TINGGI = 630;

    private const LEBAR_TEKS = 640; // selebihnya untuk gambar pelajar

    public function jpeg(PeringatanKelas $peringatan): string
    {
        $kanvas = $this->muatNaik($peringatan) ?? $this->lukis($peringatan);

        ob_start();
        imagejpeg($kanvas, null, 84); // WhatsApp abaikan gambar yang terlalu besar

        return ob_get_clean();
    }

    private function muatNaik(PeringatanKelas $peringatan): ?GdImage
    {
        $cakera = Storage::disk('public');

        if (! $peringatan->gambar || ! $cakera->exists($peringatan->gambar)) {
            return null;
        }

        $asal = @imagecreatefromstring($cakera->get($peringatan->gambar));

        if (! $asal) {
            return null;
        }

        // Potong di tengah supaya memenuhi kanvas
        [$l, $t] = [imagesx($asal), imagesy($asal)];
        $skala = min($l / self::LEBAR, $t / self::TINGGI);
        [$potongL, $potongT] = [(int) (self::LEBAR * $skala), (int) (self::TINGGI * $skala)];

        $kanvas = imagecreatetruecolor(self::LEBAR, self::TINGGI);
        imagefill($kanvas, 0, 0, imagecolorallocate($kanvas, 255, 255, 255));
        imagecopyresampled($kanvas, $asal, 0, 0, intdiv($l - $potongL, 2), intdiv($t - $potongT, 2), self::LEBAR, self::TINGGI, $potongL, $potongT);

        return $kanvas;
    }

    private function lukis(PeringatanKelas $peringatan): GdImage
    {
        $k = imagecreatetruecolor(self::LEBAR, self::TINGGI);
        $putih = imagecolorallocate($k, 255, 255, 255);
        $kuning = imagecolorallocate($k, 255, 216, 77);
        $gelap = imagecolorallocate($k, 36, 26, 61);

        for ($y = 0; $y < self::TINGGI; $y++) {
            $n = $y / self::TINGGI;
            imageline($k, 0, $y, self::LEBAR, $y, imagecolorallocate($k, (int) (98 - 38 * $n), (int) (34 - 18 * $n), (int) (184 - 54 * $n)));
        }
        imagefilledellipse($k, 960, 400, 640, 640, imagecolorallocatealpha($k, 255, 255, 255, 114));

        $pelajar = imagecreatefromwebp(public_path('images/pelajar-hero.webp'));
        imagecopyresampled($k, $pelajar, 640, 182, 0, 0, 560, 448, imagesx($pelajar), imagesy($pelajar));

        $this->tulis($k, 'Pusat Tuisyen Akademik Terbilang', 22, 60, 82, $putih, 'SemiBold');

        // Tajuk: paling banyak dua baris bagi kelas dan topik
        $y = $this->perenggan($k, $peringatan->kelas, 54, 178, $kuning, 'Bold', 1);
        $y = $this->perenggan($k, $peringatan->topik, 36, $y + 6, $putih, 'SemiBold', 3);

        // Tarikh dan masa di bawah, dalam kotak kuning
        $tarikh = $peringatan->tarikhPenuh();
        $lebar = max($this->lebar($tarikh, 26, 'SemiBold'), $this->lebar($peringatan->masa, 38, 'Bold')) + 64;
        $this->kotak($k, 60, 434, $lebar, 142, 26, $kuning);
        $this->tulis($k, $tarikh, 26, 92, 488, $gelap, 'SemiBold');
        $this->tulis($k, $peringatan->masa, 38, 92, 550, $gelap, 'Bold');

        return $k;
    }

    /** Teks panjang dipecah ikut perkataan. Pulangkan y untuk baris seterusnya. */
    private function perenggan(GdImage $k, string $teks, int $saiz, int $y, int $warna, string $berat, int $maksimum): int
    {
        while ($maksimum === 1 && $saiz > 30 && $this->lebar($teks, $saiz, $berat) > self::LEBAR_TEKS) {
            $saiz -= 2;
        }

        $baris = [''];
        foreach (preg_split('/\s+/', $teks) as $kata) {
            $cuba = trim(end($baris).' '.$kata);
            if ($this->lebar($cuba, $saiz, $berat) <= self::LEBAR_TEKS || end($baris) === '') {
                $baris[array_key_last($baris)] = $cuba;
            } else {
                $baris[] = $kata;
            }
        }

        if (count($baris) > $maksimum) {
            $baris = array_slice($baris, 0, $maksimum);
            $baris[$maksimum - 1] .= '...';
        }

        foreach ($baris as $b) {
            $this->tulis($k, $b, $saiz, 60, $y, $warna, $berat);
            $y += (int) ($saiz * 1.65);
        }

        return $y;
    }

    private function tulis(GdImage $k, string $teks, int $saiz, int $x, int $y, int $warna, string $berat): void
    {
        imagettftext($k, $saiz, 0, $x, $y, $warna, $this->fon($berat), $teks);
    }

    private function lebar(string $teks, int $saiz, string $berat): int
    {
        $kotak = imagettfbbox($saiz, 0, $this->fon($berat), $teks);

        return $kotak[2] - $kotak[0];
    }

    private function fon(string $berat): string
    {
        return resource_path("fonts/Poppins-{$berat}.ttf");
    }

    private function kotak(GdImage $k, int $x, int $y, int $l, int $t, int $j, int $warna): void
    {
        imagefilledrectangle($k, $x + $j, $y, $x + $l - $j, $y + $t, $warna);
        imagefilledrectangle($k, $x, $y + $j, $x + $l, $y + $t - $j, $warna);
        foreach ([[$x + $j, $y + $j], [$x + $l - $j, $y + $j], [$x + $j, $y + $t - $j], [$x + $l - $j, $y + $t - $j]] as [$cx, $cy]) {
            imagefilledellipse($k, $cx, $cy, $j * 2, $j * 2, $warna);
        }
    }
}
