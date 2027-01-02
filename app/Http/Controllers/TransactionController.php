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
use App\Services\MesejWasap;
use App\Services\YuranBulanan;
use Illuminate\Validation\Rule;
use Inertia\Inertia;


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

        // Resit ada nama dan emel: hanya pemilik atau staf
        if (Auth::id() !== $transaction->user_id && ! Auth::user()->isStaff()) {
            abort(403);
        }
        
        $pdf = Pdf::loadView('pdf.receipt', compact('transaction'));
        
        return $pdf->stream('resit-pembayaran-' . $transaction->id . '.pdf');
    }

    /** Resit melalui link WhatsApp (link bertandatangan, tanpa login). */
    public function resitAwam(Transaction $transaction)
    {
        abort_unless($transaction->status === 'success', 404);

        return Pdf::loadView('pdf.receipt', compact('transaction'))
            ->stream('resit-pembayaran-'.$transaction->id.'.pdf');
    }

    /** Dibuka selepas Toyyibpay sahkan bayaran (link bertandatangan, tanpa login). */
    public function berjaya(Transaction $transaction, MesejWasap $wasap)
    {
        abort_unless($transaction->status === 'success', 404);

        return Inertia::render('Bayaran/Berjaya', [
            'jumlah' => (float) $transaction->jumlah,
            'keterangan' => $transaction->keterangan(),
            'pelajar' => $transaction->daftar?->student_name ?? '',
            'pautanResit' => $wasap->pautanResit($transaction),
            'pautanWasap' => $wasap->simpanResit($transaction),
        ]);
    }

    /**
     * Buka bil Toyyibpay untuk yuran bulanan, modul atau bayaran lain.
     */
    public function payYuran(Request $request, YuranBulanan $yuran)
    {
        $bulanan = $request->type === 'monthly';

        $data = $request->validate([
            'type' => ['required', Rule::in(['monthly', 'module', 'other', 'registration'])],
            'daftar_id' => ['required', 'integer'],
            'amount' => ['required', 'numeric', 'min:1', 'max:9999'],
            'bulan' => [Rule::requiredIf($bulanan), 'nullable', Rule::in(YuranBulanan::BULAN)],
            'tahun' => [Rule::requiredIf($bulanan), 'nullable', 'integer', 'between:'.(now()->year - 1).','.(now()->year + 1)],
        ]);

        $user = Auth::user();
        $jumlah = round((float) $data['amount'], 2);

        // Hanya anak bawah akaun ini. Kelas diambil dari DB, bukan dari browser.
        $anak = $yuran->senaraiAnak($user)->firstWhere('daftar_id', (int) $data['daftar_id']);

        if (! $anak) {
            return back()->with('error', 'Rekod pendaftaran tidak dijumpai. Sila hubungi admin.');
        }

        if ($bulanan) {
            $status = $yuran->semak($anak, $data['bulan'], (int) $data['tahun']);
            $ralat = $this->semakJumlahYuran($jumlah, $status);

            if ($ralat) {
                return back()->with('error', $ralat);
            }
        }

        $hargaPenuh = $bulanan ? $anak['yuran'] : $jumlah;

        if ($data['type'] === 'registration') {
            $baki = $yuran->bakiPendaftaran($anak['daftar_id']);

            if ($baki <= 0 || $jumlah > $baki) {
                return back()->with('error', $baki <= 0 ? 'Bayaran pendaftaran sudah selesai.' : 'Baki pendaftaran hanya RM '.number_format($baki, 2).'.');
            }

            $hargaPenuh = Transaction::where('daftar_id', $anak['daftar_id'])->where('type', 'registration')
                ->where('status', 'success')->orderBy('id')->value('harga_kelas');
        }

        try {
            $bill = [
                'billName' => $data['type'] === 'registration' ? 'Baki Pendaftaran' : 'Bayaran '.ucfirst($data['type']),
                'billDescription' => ($data['type'] === 'registration' ? 'Baki pendaftaran' : 'Bayaran '.$data['type']).' untuk kelas '.$anak['kelas'],
                'billPriceSetting' => 1,
                'billPayorInfo' => 1,
                'billExternalReferenceNo' => 'FEES-'.time(),
                'billAmount' => (int) round($jumlah * 100), // dalam sen
                'billReturnUrl' => route('toyyibpay.callback', ['daftar_id' => $anak['daftar_id']]),
                'billCallbackUrl' => route('toyyibpay.callback', ['daftar_id' => $anak['daftar_id']]),
                'billTo' => $user->name,
                'billEmail' => $user->email,
                'billPhone' => $anak['telefon'],
                'billPaymentChannel' => '0',
            ];

            $respons = ToyyibpayFacade::createBill(config('toyyibpay.category_code'), (object) $bill);
            $kodBil = $respons[0]->BillCode ?? null;

            if (! $kodBil) {
                return back()->with('error', 'Gagal menghubungi Toyyibpay. Sila cuba lagi.');
            }

            Transaction::create([
                'user_id' => $user->id,
                'daftar_id' => $anak['daftar_id'],
                'type' => $data['type'],
                'bulan' => $bulanan ? $data['bulan'] : null,
                'tahun' => $bulanan ? $data['tahun'] : null,
                'kelas' => $anak['kelas'],
                'harga_kelas' => $hargaPenuh,
                'jumlah' => $jumlah,
                'bill_code' => $kodBil,
                'status' => 'pending',
                'tarikh' => now(),
            ]);

            // Laman luar: buka penuh (jalan untuk Vue dan Blade)
            return Inertia::location(ToyyibpayFacade::billPaymentLink($kodBil));
        } catch (\Exception $e) {
            Log::error('PayYuran Error: '.$e->getMessage());

            return back()->with('error', 'Sistem pembayaran tidak dapat dihubungi. Sila cuba lagi.');
        }
    }

    /** Pulangkan mesej ralat, atau null jika jumlah sah. */
    private function semakJumlahYuran(float $jumlah, array $status): ?string
    {
        $tempoh = $status['bulan'].' '.$status['tahun'];

        if ($status['yuran'] <= 0) {
            return 'Yuran kelas ini belum ditetapkan. Sila hubungi admin.';
        }

        if ($status['tutup']) {
            return "Pelajar sudah berhenti sebelum {$tempoh}.";
        }

        if ($status['baki'] <= 0) {
            return "Yuran {$tempoh} sudah dibayar.";
        }

        if ($jumlah < $status['minimum']) {
            return "Bayaran minimum untuk {$tempoh} ialah RM ".number_format($status['minimum'], 2).'.';
        }

        if ($jumlah > $status['baki']) {
            return "Baki yuran {$tempoh} hanya RM ".number_format($status['baki'], 2).'.';
        }

        return null;
    }

    public function bayaranPage(YuranBulanan $yuran)
    {
        $tahunIni = now()->year;
        // Julat tahun yang sama dengan semakan payYuran
        $senaraiTahun = [$tahunIni - 1, $tahunIni, $tahunIni + 1];

        $anak = $yuran->senaraiAnak(Auth::user())->map(fn (array $anak) => [
            'daftar_id' => $anak['daftar_id'],
            'nama' => $anak['nama'],
            'kelas' => $anak['kelas'],
            'yuran' => $anak['yuran'],
            'baki_daftar' => $yuran->bakiPendaftaran($anak['daftar_id']),
            // status[tahun][bulan] = { dibayar, baki, minimum }
            'status' => collect($senaraiTahun)->mapWithKeys(fn (int $tahun) => [
                $tahun => collect(YuranBulanan::BULAN)->mapWithKeys(fn (string $bulan) => [
                    $bulan => collect($yuran->semak($anak, $bulan, $tahun))->only('dibayar', 'baki', 'minimum', 'tutup'),
                ]),
            ]),
        ]);

        return Inertia::render('Bayaran/Index', [
            'anak' => $anak,
            'senaraiBulan' => YuranBulanan::BULAN,
            'senaraiTahun' => $senaraiTahun,
            'bulanIni' => YuranBulanan::BULAN[now()->month - 1],
            'tahunIni' => $tahunIni,
        ]);
    }

    /** Sejarah bayaran ibu bapa. */
    public function listTransactions()
    {
        $bayaran = Transaction::with('daftar.pelajar')
            ->where('user_id', Auth::id())
            ->where('jumlah', '>', 0)
            ->latest()
            ->get()
            ->map(fn (Transaction $t) => [
                ...$t->only(['id', 'daftar_id', 'status', 'bill_code']),
                'pelajar' => $t->daftar?->pelajar?->nama ?? $t->daftar?->student_name ?? '',
                'jumlah' => (float) $t->jumlah,
                'keterangan' => $t->keterangan(),
                'tarikh' => ($t->tarikh ?? $t->created_at)->toDateString(),
            ]);

        return Inertia::render('Sejarah/Index', ['bayaran' => $bayaran]);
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
