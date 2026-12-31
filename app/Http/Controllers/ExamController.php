<?php

namespace App\Http\Controllers;

use App\Models\ExamQuestion;
use App\Models\Markah;
use App\Models\Ujian;
use App\Services\YuranBulanan;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

/** Ujian (ibu bapa): keputusan setiap anak, ujian akan datang dan latihan yang sedang dibuka. */
class ExamController extends Controller
{
    public function index(Request $request, YuranBulanan $yuran): Response
    {
        $anak = $yuran->senaraiAnak($request->user())->whereNotNull('pelajar_id')->values();
        $markah = Markah::whereIn('pelajar_id', $anak->pluck('pelajar_id'))->get()->groupBy('pelajar_id');

        $akanDatang = Ujian::whereIn('kelas', $anak->pluck('kelas'))->whereDate('tarikh', '>=', now())->orderBy('tarikh')->get()->groupBy('kelas');

        return Inertia::render('Ujian/Index', [
            'anak' => $anak->map(fn (array $a) => [
                'daftar_id' => $a['daftar_id'],
                'nama' => $a['nama'],
                'kelas' => $a['kelas'],
                'ujian' => $this->ikutUjian($markah->get($a['pelajar_id'], collect())),
                'akanDatang' => $akanDatang->get($a['kelas'], collect())->map(fn (Ujian $u) => [
                    ...$u->only(['id', 'nama', 'subjek', 'masa', 'nota']),
                    'tarikh' => $u->tarikh->toDateString(),
                ])->values(),
            ]),
            'latihan' => ExamQuestion::where('is_aktif', true)->withCount('questions')->latest()->get()->map(fn (ExamQuestion $e) => [
                ...$e->only(['id', 'judul', 'subjek', 'tingkatan', 'deskripsi', 'durasi_menit']),
                'soalan' => $e->questions_count,
            ]),
        ]);
    }

    /** Satu baris bagi setiap ujian, yang terbaru dahulu. */
    private function ikutUjian(Collection $markah): Collection
    {
        return $markah->groupBy('ujian')
            ->map(fn (Collection $kertas, string $nama) => [
                'nama' => $nama,
                'tarikh' => $kertas->max('tarikh')?->toDateString(),
                'purata' => (int) round($kertas->avg('markah')),
                'subjek' => $kertas->sortByDesc('markah')->map(fn (Markah $m) => $m->only(['id', 'subjek', 'markah']))->values(),
            ])
            ->sortByDesc('tarikh')
            ->values();
    }
}
