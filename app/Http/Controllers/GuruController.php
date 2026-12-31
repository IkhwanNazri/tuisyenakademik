<?php

namespace App\Http\Controllers;

use App\Services\KalendarKelas;
use App\Services\PapanGuru;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Halaman untuk guru (role: guru). Lantikan guru oleh admin: Admin\GuruController */
class GuruController extends Controller
{
    public function dashboard(Request $request, PapanGuru $papan): Response
    {
        return Inertia::render('Dashboard/Guru', ['papan' => $papan->data($request->user())]);
    }

    public function jadual(Request $request, PapanGuru $papan, KalendarKelas $kalendar): Response
    {
        $namaKelas = $request->user()->kelasDiajar();

        return Inertia::render('Guru/Jadual', [
            'kelas' => $papan->kelas($namaKelas),
            'kalendar' => $kalendar->acara($namaKelas),
        ]);
    }

    public function pelajar(Request $request, PapanGuru $papan): Response
    {
        $namaKelas = $request->user()->kelasDiajar();

        return Inertia::render('Guru/Pelajar', [
            'kelas' => $namaKelas,
            'pelajar' => $papan->pelajar($namaKelas),
        ]);
    }
}
