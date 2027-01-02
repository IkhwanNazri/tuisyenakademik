<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\DaftarController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\QRCodeController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PeringatanAwamController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Artisan;

// 1. HOME & VIEW DAFTAR
// Homepage: resources/js/Pages/Utama/Index.vue. Kelas dan yuran dari config/pakej.php.
Route::get('/', fn () => Inertia\Inertia::render('Utama/Index', [
    'sesi' => config('pakej.sesi'),
    'kelas' => config('pakej.kelas'),
    'telefon' => config('pusat.telefon_admin'),
])->rootView('utama'));

// Cadangan homepage lama, tidak dipautkan di mana-mana.
Route::view('/homepage-baru', 'rumah');

// Tukar nama route 'GET' supaya tak clash dengan POST pendaftaran
Route::get('/daftar', [DaftarController::class, 'create'])->name('daftar');
Route::get('/daftar/ujian', [DaftarController::class, 'ujian'])->name('daftar.ujian');

// 2. LOGIC PENDAFTARAN
// Alert MyKid / email yang sudah didaftarkan. Ada had supaya tidak boleh diguna untuk meneka nombor.
Route::post('/daftar/semak', [DaftarController::class, 'semak'])->middleware('throttle:20,1')->name('daftar.semak');
Route::post('/daftar', [DaftarController::class, 'register'])->name('daftar.submit');
Route::get('/payment/manual/{bill_code}', [DaftarController::class, 'showManualPayment'])->name('payment.manual');
Route::post('/payment/upload/{bill_code}', [DaftarController::class, 'processManualUpload'])->name('payment.upload');
Route::get('/mula', fn () => Inertia\Inertia::render('Daftar/Onboarding', [
    'sesi' => config('pakej.sesi'),
]))->name('mula');


// 3. AUTHENTICATION (Asal User)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:30,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Link WhatsApp daripada admin: ibu bapa tetapkan password sendiri
Route::get('/akaun/{user}/password', [\App\Http\Controllers\Auth\NewPasswordController::class, 'dariPautan'])
    ->middleware('signed')
    ->name('akaun.password');

// Link WhatsApp daripada admin: resit tanpa perlu login
Route::get('/resit/{transaction}', [TransactionController::class, 'resitAwam'])
    ->middleware('signed')
    ->name('resit.awam');

// Selepas bayaran berjaya: buka atau simpan resit
Route::get('/bayaran-berjaya/{transaction}', [TransactionController::class, 'berjaya'])
    ->middleware('signed')
    ->name('bayaran.berjaya');

// Link peringatan kelas dalam WhatsApp, dengan banner untuk thumbnail.
// Banner tanpa session (boleh di-cache) dan tanpa .jpg (nginx selalunya mencari fail sebenar bagi .jpg)
Route::get('/kelas/{kod}', [PeringatanAwamController::class, 'papar'])->name('peringatan.papar');
Route::get('/kelas/{kod}/banner', [PeringatanAwamController::class, 'banner'])->withoutMiddleware('web')->name('peringatan.banner');

// 4. TOYYIBPAY & TRANSAKSI
Route::match(['get', 'post'], '/toyyibpay/callback', [DaftarController::class, 'callback'])->name('toyyibpay.callback');
Route::get('/bayar/{bill_code}', [DaftarController::class, 'redirectPayment'])->name('toyyibpay.bayar');

// Page bayaran palsu: 404 kecuali di laptop dengan TOYYIBPAY_SIMULASI=true
Route::get('/simulasi-bayaran/{kodBil}', [\App\Http\Controllers\SimulasiBayaranController::class, 'papar'])->name('simulasi.papar');
Route::post('/simulasi-bayaran/{kodBil}', [\App\Http\Controllers\SimulasiBayaranController::class, 'selesai'])->name('simulasi.selesai');

// Dashboard (Vue + Inertia) ikut role
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'user'])
        ->middleware('role:user')
        ->name('dashboard');

    Route::get('/user/jadual', [\App\Http\Controllers\DashboardController::class, 'jadual'])
        ->middleware('role:user')
        ->name('user.jadual');

    Route::put('/user/anak/susunan', \App\Http\Controllers\SusunanAnakController::class)
        ->middleware('role:user')
        ->name('user.anak.susunan');

    Route::get('/user/prestasi', [\App\Http\Controllers\DashboardController::class, 'prestasi'])
        ->middleware('role:user')
        ->name('user.prestasi');

    Route::get('/panel', [\App\Http\Controllers\DashboardController::class, 'admin'])
        ->middleware('role:admin,superadmin')
        ->name('panel');

    // Halaman guru: kelas yang diajar sahaja
    Route::middleware('role:guru')->prefix('guru')->name('guru.')->group(function () {
        Route::get('/', [GuruController::class, 'dashboard'])->name('dashboard');
        Route::get('jadual', [GuruController::class, 'jadual'])->name('jadual');
        Route::get('pelajar', [GuruController::class, 'pelajar'])->name('pelajar');
        Route::get('imbas-qr', [Admin\KehadiranController::class, 'imbas'])->name('imbas');
        Route::post('imbas-qr', [Admin\KehadiranController::class, 'rekodImbasan'])->name('imbas.rekod');
    });

    // Halaman pengurusan (Vue): admin & superadmin
    Route::middleware('role:admin,superadmin')->prefix('panel')->name('panel.')->group(function () {
        $crud = ['index', 'store', 'update', 'destroy'];

        Route::resource('pendaftaran', Admin\PendaftaranController::class)->only($crud)->parameters(['pendaftaran' => 'daftar']);
        Route::post('pendaftaran/{daftar}/akaun', [Admin\PendaftaranController::class, 'bukaAkaun'])->name('pendaftaran.akaun');
        Route::resource('pelajar', Admin\PelajarController::class)->only($crud);
        Route::resource('kelas', Admin\KelasController::class)->only($crud)->parameters(['kelas' => 'kelas']);
        Route::resource('guru', Admin\GuruController::class)->only($crud);
        Route::resource('transaksi', Admin\TransaksiController::class)->only($crud);
        Route::resource('kehadiran', Admin\KehadiranController::class)->only($crud);

        Route::inertia('setting', 'Setting/Index')->name('setting');
        Route::resource('banner', Admin\BannerController::class)->only($crud);
        Route::resource('markah', Admin\MarkahController::class)->only($crud);
        Route::resource('ujian', Admin\UjianController::class)->only($crud);
        Route::post('kelas/{kelas}/ingatkan', [Admin\KelasController::class, 'ingatkan'])->name('kelas.ingatkan');
        Route::post('pelajar/ingatkan', [Admin\PelajarController::class, 'ingatkan'])->name('pelajar.ingatkan');
        Route::post('peringatan/hantar-semua', [Admin\PeringatanController::class, 'hantarSemua'])->name('peringatan.hantar-semua');
        Route::post('peringatan/{peringatan}/hantar', [Admin\PeringatanController::class, 'hantar'])->name('peringatan.hantar');
        Route::post('peringatan/{peringatan}/ingatkan', [Admin\PeringatanController::class, 'ingatkan'])->name('peringatan.ingatkan');
        Route::resource('peringatan', Admin\PeringatanController::class)->only($crud);
        Route::post('pelajar/{pelajar}/berhenti', [Admin\PelajarController::class, 'berhenti'])->name('pelajar.berhenti');
        Route::get('kad-pelajar', Admin\KadPelajarController::class)->name('kad');
        Route::get('imbas-qr', [Admin\KehadiranController::class, 'imbas'])->name('imbas');
        Route::post('imbas-qr', [Admin\KehadiranController::class, 'rekodImbasan'])->name('imbas.rekod');
    });
});

Route::get('/user', function() {
    return redirect()->route('dashboard');
})->middleware(['auth', 'verified']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notification app (PWA)
    Route::post('/notifikasi', [\App\Http\Controllers\LanggananPushController::class, 'store'])->middleware('throttle:20,1')->name('notifikasi.hidup');
    Route::delete('/notifikasi', [\App\Http\Controllers\LanggananPushController::class, 'destroy'])->name('notifikasi.mati');

    // Receipt & PDF
    Route::get('/transaction/{transaction}/receipt', [TransactionController::class, 'downloadReceipt'])->name('transaction.receipt');
    Route::get('/transaction/{id}/pdf', [TransactionController::class, 'generateReceipt'])->name('transaction.pdf');

    // QR Code System
    Route::get('/pelajar/{pelajar}/qr', [QRCodeController::class, 'showQrCode'])->name('pelajar.qr');
    Route::get('/scan-qr', [QRCodeController::class, 'scanQrPage'])->middleware('role:admin,superadmin')->name('scan.qr');
    Route::post('/get-pelajar', [QRCodeController::class, 'getPelajarData'])->middleware('role:admin,superadmin')->name('get.pelajar');

    // Fee Payment System
    Route::post('/pay-yuran', [TransactionController::class, 'payYuran'])->name('pay.yuran');
    // Fee Payment System
    Route::post('/pay-yuran', [TransactionController::class, 'payYuran'])->name('pay.yuran');
    Route::get('/user/bayaran', [TransactionController::class, 'bayaranPage'])->name('user.bayaran');

    // Custom History & Exams
    Route::get('/user/sejarah', [TransactionController::class, 'listTransactions'])->middleware('role:user')->name('user.transactions');
    Route::get('/user/peperiksaan', [\App\Http\Controllers\ExamController::class, 'index'])->middleware('role:user')->name('user.exams');
    Route::delete('/transaction/{transaction}', [TransactionController::class, 'destroy'])->name('transaction.destroy');
});

// Route Debug
// Route::get('/test-pdf/{id}', [TransactionController::class, 'generateReceipt'])->name('test.pdf');
// Route::get('/clear', function() {
//     Artisan::call('optimize:clear');
//     return "Cache Cleared!";
// });


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/bayaran', [TransactionController::class, 'bayaranPage'])->name('bayaran.page');

    // OR alternatif guna prefix lain
    // Route::get('/portal/bayaran', function () { ... })->name('portal.bayaran');
    // Route::get('/payment', function () { ... })->name('payment.page');
});

// Auth routes dari Breeze (Untuk Lupa Password dll)
require __DIR__.'/auth.php';
