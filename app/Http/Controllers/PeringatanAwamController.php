<?php

namespace App\Http\Controllers;

use App\Models\PeringatanKelas;
use App\Services\BannerPeringatan;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Link dalam WhatsApp peringatan kelas. WhatsApp membaca tag og:image di page ini untuk thumbnail.
 * Tiada maklumat pelajar di sini, jadi tidak perlu login.
 */
class PeringatanAwamController extends Controller
{
    public function papar(string $kod): View
    {
        return view('peringatan', ['peringatan' => PeringatanKelas::where('kod', $kod)->firstOrFail()]);
    }

    public function banner(string $kod, BannerPeringatan $banner): Response
    {
        $peringatan = PeringatanKelas::where('kod', $kod)->firstOrFail();

        return response($banner->jpeg($peringatan), 200, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
