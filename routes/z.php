<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DaftarController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\QRCodeController;

// 1. HOME & VIEW DAFTAR
Route::get('/', function () {
    return view('index');
});

// Tukar nama route 'GET' supaya tak clash dengan POST pendaftaran
Route::get('/daftar', function () {
    return view('daftar');
})->name('daftar');

// 2. LOGIC PENDAFTARAN (Inilah yang selesaikan error POST kau)
// Pastikan method di <form action="/daftar" method="POST">
Route::post('/daftar', [DaftarController::class, 'register'])->name('daftar.submit');
Route::get('/payment/manual/{bill_code}', [DaftarController::class, 'showManualPayment'])->name('payment.manual');
Route::post('/payment/upload/{bill_code}', [DaftarController::class, 'processManualUpload'])->name('payment.upload');

// 3. AUTHENTICATION
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 4. TOYYIBPAY & TRANSAKSI
Route::get('/toyyibpay/callback', [DaftarController::class, 'callback'])->name('toyyibpay.callback');
Route::get('/bayar/{bill_code}', [DaftarController::class, 'redirectPayment'])->name('toyyibpay.bayar');

// 5. PROTECTED ROUTES (Hanya selepas Login)
Route::middleware(['auth'])->group(function () {
    
    // Receipt & PDF
    Route::get('/transaction/{transaction}/receipt', [TransactionController::class, 'downloadReceipt'])->name('transaction.receipt');
    Route::get('/transaction/{id}/pdf', [TransactionController::class, 'generateReceipt'])->name('transaction.pdf');

    // QR Code System
    Route::get('/pelajar/{pelajar}/qr', [QRCodeController::class, 'showQrCode'])->name('pelajar.qr');
    Route::get('/scan-qr', [QRCodeController::class, 'scanQrPage'])->name('scan.qr');
    Route::post('/get-pelajar', [QRCodeController::class, 'getPelajarData'])->name('get.pelajar');
});

// Route Debug (Buang bila dah production)
Route::get('/test-pdf/{id}', [TransactionController::class, 'generateReceipt'])->name('test.pdf');