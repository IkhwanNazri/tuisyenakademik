<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelajar;
use Inertia\Inertia;
use Inertia\Response;

/** Cetak kad pelajar dengan QR kehadiran. Pilihan dan cetakan dibuat di browser. */
class KadPelajarController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('KadPelajar/Index', [
            'pelajar' => Pelajar::aktif()->orderBy('kelas')->orderBy('nama')->get(['id', 'nama', 'kelas']),
        ]);
    }
}
