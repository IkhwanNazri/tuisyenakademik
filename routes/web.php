<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DaftarController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\QRCodeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Artisan;

// 1. HOME & VIEW DAFTAR
Route::get('/', function () {
    return view('index'); // Tunjuk index asal user
});

// Tukar nama route 'GET' supaya tak clash dengan POST pendaftaran
Route::get('/daftar', function () {
    return view('daftar');
})->name('daftar');

// 2. LOGIC PENDAFTARAN
Route::post('/daftar', [DaftarController::class, 'register'])->name('daftar.submit');
Route::get('/payment/manual/{bill_code}', [DaftarController::class, 'showManualPayment'])->name('payment.manual');
Route::post('/payment/upload/{bill_code}', [DaftarController::class, 'processManualUpload'])->name('payment.upload');

// 3. AUTHENTICATION (Asal User)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 4. TOYYIBPAY & TRANSAKSI
Route::match(['get', 'post'], '/toyyibpay/callback', [DaftarController::class, 'callback'])->name('toyyibpay.callback');
Route::get('/bayar/{bill_code}', [DaftarController::class, 'redirectPayment'])->name('toyyibpay.bayar');

// Dashboard (Vue + Inertia) ikut role
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'user'])
        ->middleware('role:user')
        ->name('dashboard');

    Route::get('/panel', [\App\Http\Controllers\DashboardController::class, 'admin'])
        ->middleware('role:admin,superadmin')
        ->name('panel');

    // CRUD Pendaftaran (Vue): admin & superadmin
    Route::middleware('role:admin,superadmin')->prefix('panel')->group(function () {
        Route::resource('pendaftaran', \App\Http\Controllers\Admin\PendaftaranController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['pendaftaran' => 'daftar']);
    });
});

Route::get('/user', function() {
    return redirect()->route('dashboard');
})->middleware(['auth', 'verified']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Receipt & PDF
    Route::get('/transaction/{transaction}/receipt', [TransactionController::class, 'downloadReceipt'])->name('transaction.receipt');
    Route::get('/transaction/{id}/pdf', [TransactionController::class, 'generateReceipt'])->name('transaction.pdf');

    // QR Code System
    Route::get('/pelajar/{pelajar}/qr', [QRCodeController::class, 'showQrCode'])->name('pelajar.qr');
    Route::get('/scan-qr', [QRCodeController::class, 'scanQrPage'])->name('scan.qr');
    Route::post('/get-pelajar', [QRCodeController::class, 'getPelajarData'])->name('get.pelajar');

    // Fee Payment System
    Route::post('/pay-yuran', [TransactionController::class, 'payYuran'])->name('pay.yuran');
    // Fee Payment System
    Route::post('/pay-yuran', [TransactionController::class, 'payYuran'])->name('pay.yuran');
    Route::get('/user/bayaran', [TransactionController::class, 'bayaranPage'])->name('user.bayaran');
    
    // Custom History & Exams
    Route::get('/user/sejarah', [TransactionController::class, 'listTransactions'])->name('user.transactions');
    Route::get('/user/peperiksaan', [\App\Http\Controllers\ExamController::class, 'index'])->name('user.exams');
    Route::get('/user/peperiksaan/{exam}', [\App\Http\Controllers\ExamController::class, 'show'])->name('user.exams.show');
    Route::delete('/transaction/{transaction}', [TransactionController::class, 'destroy'])->name('transaction.destroy');
});

// Route Debug
// Route::get('/test-pdf/{id}', [TransactionController::class, 'generateReceipt'])->name('test.pdf');
// Route::get('/clear', function() {
//     Artisan::call('optimize:clear');
//     return "Cache Cleared!";
// });


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/bayaran', function () {
        $user = Auth::user();
        
        $latestTransaction = \App\Models\Transaction::where('user_id', $user->id)
            ->where('type', 'registration')
            ->latest()
            ->first();
        
        $student = null;
        $kelasInfo = null;
        
        if ($latestTransaction) {
            $student = \App\Models\Pelajar::where('daftar_id', $latestTransaction->daftar_id)->first();
            if ($student) {
                $kelasInfo = \App\Models\Kelas::where('nama', $student->kelas)->first();
            }
        }

        $months = ['Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun', 'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'];
        
        $monthlyStatus = [];
        foreach ($months as $m) {
            $paid = \App\Models\Transaction::where('user_id', $user->id)
                ->where('status', 'success')
                ->where('type', 'monthly')
                ->where('bulan', $m)
                ->sum('jumlah');
            $monthlyStatus[$m] = $paid;
        }

        return view('user.bayaran', compact('student', 'kelasInfo', 'months', 'monthlyStatus'));
    })->name('bayaran.page');
    
    // OR alternatif guna prefix lain
    // Route::get('/portal/bayaran', function () { ... })->name('portal.bayaran');
    // Route::get('/payment', function () { ... })->name('payment.page');
});

// Auth routes dari Breeze (Untuk Lupa Password dll)
require __DIR__.'/auth.php';

Route::get('/try', function () {
    return view('try');
})->name('try');