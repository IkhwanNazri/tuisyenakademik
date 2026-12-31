<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use App\Models\Kelas;
use App\Models\Daftar;
use App\Models\Pelajar;
use Tarsoft\Toyyibpay\ToyyibpayFacade;
use Illuminate\Support\Facades\Log;


class TransactionController extends Controller
{
    public function downloadReceipt(Transaction $transaction)
    {
        // Pastikan hanya user yang berhak boleh akses
        if (Auth::id() !== $transaction->user_id) {
            abort(403);
        }
        $pdf = Pdf::loadView('pdf.receipt', compact('transaction'));
        return $pdf->download('resit-transaction-' . $transaction->id . '.pdf');
    }

    public function generateReceipt($id)
    {
        $transaction = Transaction::with('user')->findOrFail($id);
        
        $pdf = Pdf::loadView('pdf.receipt', compact('transaction'));
        
        return $pdf->stream('resit-pembayaran-' . $transaction->id . '.pdf');
    }

    public function payYuran(Request $request)
    {
        $user = Auth::user();
        $type = $request->type; // 'monthly' or 'module'
        $amount = $request->amount; // Custom amount from input
        $bulan = ($type === 'monthly') ? $request->bulan : null;
        
        if (!$amount || $amount <= 0) {
            return back()->with('error', 'Sila masukkan jumlah bayaran yang sah.');
        }

        $kelas_name = $request->kelas;
        
        // Find associated daftar_id (from earliest successful registration)
        $registration = Transaction::where('user_id', $user->id)
            ->where('type', 'registration')
            ->orderBy('created_at', 'asc')
            ->first();
            
        if (!$registration) {
            return back()->with('error', 'Rekod pendaftaran tidak dijumpai. Sila hubungi admin.');
        }

        try {
            $bill = [
                'userSecretKey' => config('toyyibpay.key'), // Assuming it's in config or use hardcoded like in DaftarController
                'categoryCode' => config('toyyibpay.category_code'),
                'billName' => 'Bayaran ' . ucfirst($type),
                'billDescription' => 'Bayaran ' . $type . ' untuk kelas ' . $kelas_name,
                'billPriceSetting' => 1,
                'billPayorInfo' => 1,
                'billExternalReferenceNo' => 'FEES-' . time(),
                'billAmount' => (int)($amount * 100),
                'billReturnUrl' => route('toyyibpay.callback', ['daftar_id' => $registration->daftar_id]),
                'billCallbackUrl' => route('toyyibpay.callback', ['daftar_id' => $registration->daftar_id]),
                'billTo' => $user->name,
                'billEmail' => $user->email,
                'billPhone' => '0123456789', // We should probably store phone in user table
                'billPaymentChannel' => '0',
            ];
            
            // Note: Use the same hardcoded key from DaftarController if config is not set
            $uKey = config('toyyibpay.client_secret');
            $cCode = 'lh21w2f1';

            $data = ToyyibpayFacade::createBill($cCode, (object) $bill);
            
            if (isset($data[0]->BillCode)) {
                $bill_code = $data[0]->BillCode;
                
                Transaction::create([
                    'user_id' => $user->id,
                    'daftar_id' => $registration->daftar_id,
                    'type' => $type,
                    'bulan' => $bulan,
                    'kelas' => $kelas_name,
                    'harga_kelas' => $amount,
                    'jumlah' => $amount,
                    'bill_code' => $bill_code,
                    'status' => 'pending',
                    'tarikh' => now(),
                ]);

                return redirect(ToyyibpayFacade::billPaymentLink($bill_code));
            }
            
            return back()->with('error', 'Gagal menghubungi Toyyibpay. Sila cuba lagi.');
            
        } catch (\Exception $e) {
            Log::error('PayYuran Error: ' . $e->getMessage());
            return back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }
    
    
    
    public function bayaranPage()
{
    $user = Auth::user();
    
    // Get student info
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

    // Get monthly payment status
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
}

public function listTransactions()
{
    $user = Auth::user();
    $transactions = Transaction::where('user_id', $user->id)
        ->latest()
        ->paginate(10);
        
    return view('user.transactions', compact('transactions'));
}

public function destroy(Transaction $transaction)
{
    // Only allow owner to delete and only if it's pending
    if (Auth::id() !== $transaction->user_id) {
        abort(403);
    }

    if ($transaction->status !== 'pending' && $transaction->status !== '2' && $transaction->status !== 'failed') {
        return back()->with('error', 'Hanya transaksi yang belum dibayar sahaja boleh dibatalkan.');
    }

    $transaction->delete();
    return back()->with('success', 'Transaksi telah berjaya dibatalkan.');
}
}
