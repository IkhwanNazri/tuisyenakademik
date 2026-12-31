<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelajar;
use App\Models\Daftar;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;

class DaftarController extends Controller
{
    public function register(Request $request)
    {
        // 1.0 Validation (Sama macam asal kau, tapi aku ringkaskan untuk jawapan ni)
        $validated = $request->validate([
            'year_intake' => 'required',
            'kelas' => 'required',
            'harga_kelas' => 'required|numeric',
            'student_name' => 'required|string|min:2',
            'mykid' => 'required|digits:12',
            'guardian_first_name' => 'required',
            'guardian_email' => 'required|email',
            'guardian_mobile' => 'required',
            'password' => 'required|min:3|confirmed',
        ]);

        // 2.0 Simpan ke table daftars
        $daftar = Daftar::create([
            'year_intake' => $request->year_intake,
            'enrollment_start' => $request->enrollment_start,
            'kelas' => $request->kelas,
            'harga_kelas' => $request->harga_kelas,
            'student_name' => $request->student_name,
            'mykid' => $request->mykid,
            'gender' => $request->gender,
            'alamat' => $request->alamat,
            'guardian_first_name' => $request->guardian_first_name,
            'guardian_email' => $request->guardian_email,
            'password' => $request->password, // Simpan plain sementara untuk create user nanti, atau terus bcrypt di sini
            'guardian_mobile' => $request->guardian_mobile,
            'status' => 'pending',
        ]);
//         $shortCode = strtoupper(Str::random(6)); 
// $bill_code = 'TAB' . $shortCode; // Contoh: TABX7K9P2

        // 3.0 Cipta rekod transaksi (Manual Mode)
        $transaction = Transaction::create([
            'daftar_id' => $daftar->id,
            'kelas' => $request->kelas,
            'harga_kelas' => $request->harga_kelas,
            'jumlah' => $request->harga_kelas,
          'bill_code' => $bill_code = 'TERBILANG' . date('dmy') . strtoupper(Str::random(4)), // Hasil: T310126A1B2,
            'status' => 'pending_payment',
            'tarikh' => now(),
        ]);

        // 4.0 Redirect ke page pembayaran (Sini kau tunjuk QR & Form Upload)
        return redirect()->route('payment.manual', $transaction->bill_code)
                         ->with('success', 'Pendaftaran berjaya disimpan. Sila jelaskan pembayaran.');
    }

    public function showManualPayment($bill_code)
{
    // Cari transaksi berdasarkan bill_code
    $transaction = \App\Models\Transaction::where('bill_code', $bill_code)->firstOrFail();

    return view('payment_manual', compact('transaction'));
}

    public function processManualUpload(Request $request, $bill_code)
{
    $request->validate([
        'resit' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);
   // Tambah underscore antara Kuala dan Lumpur
$waktuSekarang = now()->format('d/m/Y h:i A');

    $transaction = \App\Models\Transaction::where('bill_code', $bill_code)->firstOrFail();

    if ($request->hasFile('resit')) {
        // Simpan file dalam folder storage/app/public/resits
        $path = $request->file('resit')->store('resits', 'public');

        $transaction->update([
            'resit_path' => $path,
            'status' => 'waiting_verification'
        ]);

        // Automasi WhatsApp ke kau (Admin)
        $phoneAdmin = "60183249321"; 

// Bina mesej yang ada kod unik & link terus ke resit (kalau kau dah online kan web)
$pesan = "*PENGESAHAN PEMBAYARAN* 🚀\n\n";
$pesan .= "Kelas: *" . $transaction->kelas . "*\n";
$pesan .= "Kod Rujukan: *" . $transaction->bill_code . "*\n";
$pesan .= "Pelajar: " . $transaction->daftar->student_name . "\n";
$pesan .= "Jumlah: RM" . number_format($transaction->jumlah, 2) . "\n";
$pesan .= "Tarikh: " . $waktuSekarang . "\n\n";
$pesan .= "Sila semak lampiran resit yang saya muat naik.";

$waUrl = "https://wa.me/{$phoneAdmin}?text=" . urlencode($pesan);

return redirect()->away($waUrl);

        
    }

    return back()->with('error', 'Gagal muat naik resit.');
}

    // Ini method untuk kau (Admin) panggil bila dah confirm duit masuk
   public function adminApprovePayment($transaction_id)
{
    $transaction = Transaction::findOrFail($transaction_id);
    $daftar = $transaction->daftar;

    // 1. Elakkan double approval
    if ($transaction->status === 'success') {
        return back()->with('info', 'Pembayaran ini memang sudah disahkan.');
    }

    // 2. Semak jika email sudah ada dalam table users
    $userExists = User::where('email', $daftar->guardian_email)->exists();
    
    if (!$userExists) {
        User::create([
            'name' => $daftar->guardian_first_name,
            'email' => $daftar->guardian_email,
            'password' => bcrypt($daftar->password),
        ]);
    }

    $transaction->update(['status' => 'success']);
    $daftar->update(['status' => 'paid']);

    return back()->with('success', 'Pembayaran disahkan. Akaun penjaga sedia digunakan.');
}
}