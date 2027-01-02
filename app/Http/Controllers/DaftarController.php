<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Pelajar;
use App\Models\Daftar;
use App\Models\User;
use App\Models\Transaction;
use App\Services\SimulasiBayaran;
use Tarsoft\Toyyibpay\ToyyibpayFacade;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class DaftarController extends Controller
{
    /** Borang pendaftaran awam (Vue). */
    public function create(Request $request)
    {
        $senaraiKelas = $this->senaraiKelas($request);

        return Inertia::render('Daftar/Index', [
            // Link satu kelas: /daftar?kelas=tingkatan-1 (WhatsApp) atau /daftar?kelas=Tingkatan 1 (laman utama, bot)
            'kelasDipilih' => $this->cariKelas($senaraiKelas,
            $request->query('kelas'))['nama'] ?? '',
            'jenis' => in_array($request->query('jenis'), ['baru', 'lama'], true) ? $request->query('jenis') : '',
            'lokasi' => config('pusat.lokasi'),
            'akaun' => $this->akaunSediaAda($request),
            'passwordMinimum' => config('pusat.password_minimum'),
            'sesi' => config('pakej.sesi'),
            'senaraiKelas' => $senaraiKelas,
        ]);
    }

    /** Link ujian daripada admin: buka kad Kelas Ujian untuk browser ini sahaja, sehingga link tamat. */
    public function ujian(Request $request)
    {
        // Tanpa domain dalam tandatangan, supaya jalan dengan www dan tanpa www
        if (! config('pakej.ujian.aktif') || ! $request->hasValidSignature(false)) {
            return redirect('/daftar')->with('error', 'Link ujian ini sudah tamat. Minta link baru daripada admin.');
        }

        $request->session()->put('ujian_sehingga', (int) $request->query('expires'));

        return redirect()->route('daftar', ['kelas' => config('pakej.ujian.nama')]);
    }

    /** Kelas yang boleh dipilih. Kelas Ujian hanya untuk yang membuka link ujian. */
    private function senaraiKelas(Request $request): array
    {
        $ujian = config('pakej.ujian.aktif') && $request->session()->get('ujian_sehingga', 0) > now()->timestamp;

        $kelas = array_map(fn (array $k) => [
            ...$k,
            // Kelas satu subjek tiada pilihan. Tingkatan 4 & 5 kekal ikut pilih_subjek
            'subjek_bebas' => isset($k['harga_subjek'])
                || (config('pakej.pilih_bebas') && ! isset($k['pilih_subjek']) && count(array_merge(...array_values($k['jadual']))) > 1),
        ], config('pakej.kelas'));

        return $ujian ? [config('pakej.ujian'), ...$kelas] : $kelas;
    }

    private function cariKelas(array $senaraiKelas, mixed $kelas): ?array
    {
        return is_string($kelas)
            ? collect($senaraiKelas)->first(fn (array $k) => $k['nama'] === $kelas || Str::slug($k['nama']) === $kelas)
            : null;
    }

    /**
     * Ibu bapa yang sudah login mendaftar anak kedua: maklumat penjaga diisi siap, tiada password baru.
     */
    private function akaunSediaAda(Request $request): ?array
    {
        $user = $request->user();

        if ($user?->role !== User::ROLE_USER) {
            return null;
        }

        $daftarLama = Daftar::where('guardian_email', $user->email)->latest()->first();

        return [
            'nama' => $user->name,
            'email' => $user->email,
            'telefon' => $daftarLama?->guardian_mobile ?? '',
            'alamat' => $daftarLama?->alamat ?? '',
        ];
    }

    /** Semakan awal borang: MyKid, IC penjaga atau email yang sudah didaftarkan. register() semak semula. */
    public function semak(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mykid' => ['nullable', 'string', 'max:20'],
            'guardian_ic' => ['nullable', 'string', 'max:20'],
            'guardian_email' => ['nullable', 'string', 'max:255'],
        ]);
        $ic = User::bersihIc($data['guardian_ic'] ?? null);

        return response()->json([
            'mykid' => filled($data['mykid'] ?? null) && Daftar::mykidSudahDaftar($data['mykid']),
            'guardian_ic' => $ic && ! $this->akaunSediaAda($request) && User::where('ic', $ic)->exists(),
            'guardian_email' => filled($data['guardian_email'] ?? null)
                && ! $this->akaunSediaAda($request)
                && User::where('email', $data['guardian_email'])->exists(),
        ]);
    }

    public function register(Request $request)
    {
        try {
            // Sudah login: anak ini masuk ke akaun yang sama
            if ($this->akaunSediaAda($request)) {
                $passwordRawak = Str::random(32); // tidak digunakan, kerana akaun sudah ada
                $request->merge([
                    'guardian_email' => $request->user()->email,
                    'guardian_ic' => $request->user()->ic,
                    'password' => $passwordRawak,
                    'password_confirmation' => $passwordRawak,
                ]);
            }

            $request->merge(['guardian_ic' => User::bersihIc($request->guardian_ic)]);

            // Harga diambil dari config/pakej.php, bukan dari browser, supaya tidak boleh diubah
            $pakej = collect($this->senaraiKelas($request))->firstWhere('nama', $request->kelas);


            // Pelajar lama tidak bayar yuran pendaftaran: modul dan yuran bulan pertama sahaja
            $pelajarLama = $request->bayaran === 'lama' && ($pakej['pendaftaran'] ?? 0) > 0;
            // jumlah dalam pakej sudah termasuk satu subjek
            $subjekTambahan = max(0, count(array_unique((array) $request->subjek)) - 1) * ($pakej['harga_subjek'] ?? 0);
            $request->merge(['harga_kelas' => $pakej ? $pakej['jumlah'] + $subjekTambahan - ($pelajarLama ? $pakej['pendaftaran'] : 0) : null]);



            // Bayar sebahagian dahulu (sekurang-kurangnya separuh), baki dibayar dalam akaun
            $jumlahPenuh = (float) $request->harga_kelas;
            $sebahagian = $request->cara === 'sebahagian';
            // Kelas gabungan: ibu bapa pilih Tahun atau Tingkatan anak
            $tahap = $pakej['tahap'] ?? array_keys($pakej['ikut_tingkatan'] ?? []);

            $pilihSubjek = $pakej['pilih_subjek'] ?? 0;
            $subjekBebas = $pakej['subjek_bebas'] ?? false;
            $adaSubjek = $pilihSubjek || $subjekBebas;
            $mesejSubjek = $subjekBebas ? 'Sila pilih sekurang-kurangnya 1 subjek.' : "Sila pilih {$pilihSubjek} subjek.";

            $request->validate([
                // 1.0 Enrollment Information

                'kelas' => 'required|string',
                'harga_kelas' => 'required|numeric|min:0',
                'tingkatan' => $tahap ? ['required', Rule::in($tahap)] : ['exclude'],
                'amaun' => $sebahagian ? ['required', 'numeric', 'min:'.ceil($jumlahPenuh * 50) / 100, 'max:'.$jumlahPenuh] : ['exclude'],
                'subjek' => $adaSubjek ? ['required', 'array', $subjekBebas ? 'min:1' : 'size:'.$pilihSubjek] : ['exclude'],
                'subjek.*' => $adaSubjek ? ['distinct', Rule::in(array_merge(...array_values($pakej['jadual'])))] : ['exclude'],

                // 2.0 Student Details
                'student_name' => 'required|string|min:2',
                'mykid' => 'nullable|string|max:20', // anak belum ada IC
                'umur' => 'required|string',
                'gender' => 'required|string',
                'alamat' => 'required|string',



                // 3.0 Guardian Info
                'guardian_first_name' => 'required|string|min:2',


                'guardian_ic' => ['bail', $this->akaunSediaAda($request) ? 'nullable' : 'required', 'string', 'digits:12'],
                'guardian_email' => 'required|email',
                'guardian_mobile' => 'required|string|min:9',
                'password' => 'required|string|min:'.config('pusat.password_minimum'),
                'password_confirmation' => 'required|same:password',



            ], [
                // Custom error messages dalam Bahasa Melayu

                'kelas.required' => 'Sila pilih kelas.',
                'tingkatan.*' => 'Sila pilih '.implode(' atau ', $tahap).'.',
                'amaun.required' => 'Sila isi jumlah yang mahu dibayar sekarang.',
                'amaun.numeric' => 'Jumlah bayaran mestilah nombor.',
                'amaun.min' => 'Bayaran minimum RM'.number_format(ceil($jumlahPenuh * 50) / 100, 2).' (separuh daripada jumlah).',
                'amaun.max' => 'Bayaran maksimum RM'.number_format($jumlahPenuh, 2).'.',
                'subjek.*' => $mesejSubjek,
                'subjek.*.*' => $mesejSubjek,
                'harga_kelas.required' => 'Harga kelas diperlukan.',
                'harga_kelas.numeric' => 'Harga kelas mestilah nombor.',
                'harga_kelas.min' => 'Harga kelas tidak sah.',

                'student_name.required' => 'Nama pelajar diperlukan.',
                'student_name.min' => 'Nama pelajar terlalu pendek.',


                'gender.required' => 'Jantina diperlukan.',
                'umur.required' => 'Umur diperlukan.',


                'guardian_first_name.required' => 'Nama pertama penjaga diperlukan.',
                'guardian_first_name.min' => 'Nama pertama penjaga terlalu pendek.',

                'guardian_ic.required' => 'No. IC penjaga diperlukan.',
                'guardian_ic.digits' => 'No. IC penjaga mestilah 12 digit nombor.',
                'guardian_email.required' => 'Alamat email diperlukan.',
                'guardian_email.email' => 'Format alamat email tidak sah.',
                'password.required' => 'Kata laluan diperlukan.',
                'password.min' => 'Kata laluan mestilah sekurang-kurangnya '.config('pusat.password_minimum').' aksara.',
                'password_confirmation.required' => 'Pengesahan kata laluan diperlukan.',
                'password_confirmation.same' => 'Kata laluan dan pengesahan kata laluan tidak sepadan.',
                // 'guardian_relation.required' => 'Hubungan dengan pelajar diperlukan.',
                'guardian_mobile.required' => 'Nombor telefon bimbit diperlukan.',
                'guardian_mobile.min' => 'Nombor telefon bimbit terlalu pendek.',
                // 'guardian_address.required' => 'Alamat rumah diperlukan.',
                // 'guardian_address.min' => 'Alamat rumah terlalu pendek.',
                // 'guardian_salary.required' => 'Gaji diperlukan.',

                // 'how_know.required' => 'Sila pilih bagaimana anda tahu tentang kami.',
            ]);

            if (filled($request->mykid) && Daftar::mykidSudahDaftar($request->mykid)) {
                throw ValidationException::withMessages(['mykid' => 'No. MyKid ini sudah didaftarkan.']);
            }

            if (! $this->akaunSediaAda($request) && User::where('ic', $request->guardian_ic)->exists()) {
                throw ValidationException::withMessages([
                    'guardian_ic' => 'No. IC ini sudah ada akaun. Log masuk dahulu, kemudian tekan "Daftar anak lain".',
                ]);
            }

            // Email sudah ada akaun: jangan buat akaun kedua, minta login dahulu
            if (! $this->akaunSediaAda($request) && User::where('email', $request->guardian_email)->exists()) {
                throw ValidationException::withMessages([
                    'guardian_email' => 'Email ini sudah ada akaun. Log masuk dahulu, kemudian tekan "Daftar anak lain".',
                ]);
            }

            // Simpan ke table daftars
            $daftar = Daftar::create([
                // 1.0 Enrollment Information

                'kelas' => $request->kelas,
                'harga_kelas' => $request->harga_kelas,
                'tingkatan' => $tahap ? $request->tingkatan : null,
                'subjek' => $adaSubjek ? implode(', ', $request->subjek) : null,

                // 2.0 Student Details
                'student_name' => $request->student_name,
                'mykid' => $request->mykid,

                // 'religion' => $request->religion,
                // 'race' => $request->race,
                'gender' => $request->gender,
                'umur' => $request->umur,
                'alamat' => $request->alamat,

                // 'birth_date' => $request->birth_date,

                // 3.0 Guardian Info
                'guardian_first_name' => $request->guardian_first_name,

                'guardian_ic' => $request->guardian_ic,
                'guardian_email' => $request->guardian_email,
                'password' => $request->password,
                // 'guardian_relation' => $request->guardian_relation,
                'guardian_mobile' => $request->guardian_mobile,
                // 'guardian_home' => $request->guardian_home,
                // 'guardian_address' => $request->guardian_address,
                // 'guardian_occupation' => $request->guardian_occupation,
                // 'guardian_salary' => $request->guardian_salary,

                // 6.0 How do you know about us
                // 'how_know' => $request->how_know,
                'status' => 'pending',
            ]);

            // Validation tambahan sebelum hantar ke Toyyibpay
            $validationErrors = [];

            // Periksa email format
            if (!filter_var($request->guardian_email, FILTER_VALIDATE_EMAIL)) {
                $validationErrors[] = 'Alamat email tidak sah. Sila masukkan email yang betul (contoh: nama@email.com).';
            }

            // Periksa nombor telefon (mestilah nombor sahaja)
            if (!preg_match('/^[0-9+\-\s()]+$/', $request->guardian_mobile)) {
                $validationErrors[] = 'Nombor telefon tidak sah. Sila masukkan nombor telefon yang betul.';
            }

            // Periksa nama (tidak boleh kosong atau terlalu pendek)
            if (strlen(trim($request->guardian_first_name)) < 2) {
                $validationErrors[] = 'Nama pertama terlalu pendek. Sila masukkan nama yang betul.';
            }


            // Periksa harga kelas
            if (!is_numeric($request->harga_kelas) || $request->harga_kelas <= 0) {
                $validationErrors[] = 'Harga kelas tidak sah. Sila pilih kelas yang betul.';
            }

            // Periksa field lain yang diperlukan
            if (empty(trim($request->student_name))) {
                $validationErrors[] = 'Nama pelajar tidak boleh kosong.';
            }

            // if (empty(trim($request->guardian_address))) {
            //     $validationErrors[] = 'Alamat tidak boleh kosong.';
            // }

            if (empty(trim($request->password))) {
                $validationErrors[] = 'Kata laluan tidak boleh kosong.';
            } elseif (strlen($request->password) < 3) {
                $validationErrors[] = 'Kata laluan mestilah sekurang-kurangnya 3 aksara.';
            }

            // Periksa password confirmation
            if (empty(trim($request->password_confirmation))) {
                $validationErrors[] = 'Pengesahan kata laluan tidak boleh kosong.';
            } elseif ($request->password !== $request->password_confirmation) {
                $validationErrors[] = 'Kata laluan dan pengesahan kata laluan tidak sepadan.';
            }

            // MyKid anak tidak wajib, tetapi jika diisi mesti 12 digit
            if (filled($request->mykid) && !preg_match('/^\d{12}$/', preg_replace('/[^0-9]/', '', $request->mykid))) {
                $validationErrors[] = 'Nombor MyKid mestilah 12 digit nombor.';
            }

            // Jika ada validation errors, hapuskan daftar dan return error
            if (!empty($validationErrors)) {
                $daftar->delete();
                return redirect('/daftar')
                    ->with('error', implode(' ', $validationErrors))
                    ->withInput($request->except('password', 'password_confirmation'));
            }

            // Cipta bill Toyyibpay (Untuk Pelajar Baru sahaja)
            try {
                // Debug: Log data yang akan dihantar
                Log::info('Toyyibpay Debug - Data yang akan dihantar:', [
                    'email' => $request->guardian_email,
                    'phone' => $request->guardian_mobile,
                    'name' => $request->guardian_first_name,
                    'amount' => $request->harga_kelas,
                    'kelas' => $request->kelas,
                    'daftar_id' => $daftar->id
                ]);

                // Bersihkan data sebelum hantar ke Toyyibpay
                $cleanEmail = filter_var(trim($request->guardian_email), FILTER_SANITIZE_EMAIL);
                $cleanPhone = preg_replace('/[^0-9+\-\s()]/', '', $request->guardian_mobile);
                $cleanName = trim($request->guardian_first_name);

                // Harga penuh (Pendaftaran + Modul + Bulan Pertama). Pelajar lama tanpa pendaftaran
                $bayarSekarang = $sebahagian ? round((float) $request->amaun, 2) : $jumlahPenuh;
                $cleanAmount = (int) round($bayarSekarang * 100); // Convert to cents

                // Debug: Log data yang telah dibersihkan
                Log::info('Toyyibpay Debug - Data yang telah dibersihkan:', [
                    'cleanEmail' => $cleanEmail,
                    'cleanPhone' => $cleanPhone,
                    'cleanName' => $cleanName,
                    'cleanAmount' => $cleanAmount
                ]);

                // Periksa data yang telah dibersihkan
                if (empty($cleanEmail) || !filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
                    throw new \Exception('Alamat email tidak sah. Sila masukkan email yang betul (contoh: nama@email.com).');
                }

                if (empty($cleanPhone) || strlen($cleanPhone) < 8) {
                    throw new \Exception('Nombor telefon tidak sah. Sila masukkan nombor telefon yang betul.');
                }

                if (empty($cleanName) || strlen($cleanName) < 2) {
                    throw new \Exception('Nama tidak sah. Sila masukkan nama yang betul.');
                }

                if ($cleanAmount <= 0) {
                    throw new \Exception('Jumlah bayaran tidak sah. Sila pilih kelas yang betul.');
                }

                $bill = [
                    'userSecretKey' => config('toyyibpay.client_secret'),
                    'categoryCode' => config('toyyibpay.category_code'),
                    'billName' => 'Pendaftaran Kelas',
                    'billDescription' => ($pelajarLama ? 'Modul & yuran: ' : 'Bayaran kelas: ') . $request->kelas,
                    'billPriceSetting' => 1,
                    'billPayorInfo' => 1,
                    'billExternalReferenceNo' => 'PTAT2026',
                    'billAmount' => $cleanAmount,
                    'billReturnUrl' => route('toyyibpay.callback', ['daftar_id' => $daftar->id]),
                    'billCallbackUrl' => route('toyyibpay.callback', ['daftar_id' => $daftar->id]),
                    'billTo' => $cleanName,
                    'billEmail' => $cleanEmail,
                    'billPhone' => $cleanPhone,
                    'billPaymentChannel' => '0',
                ];

                // Debug: Log bill data
                Log::info('Toyyibpay Debug - Bill data:', collect($bill)->except('userSecretKey')->all());
            //       dd($data,$bill);
            // dd($data[0]->BillCode);
                $bojek = (object) $bill;
                $data = ToyyibpayFacade::createBill(config('toyyibpay.category_code'), $bojek);

                // Debug: Log response dari Toyyibpay
                Log::info('Toyyibpay Debug - Response:', [
                    'data' => $data,
                    'data_type' => gettype($data),
                    'is_array' => is_array($data),
                    'is_empty' => empty($data)
                ]);

                // Periksa response dari Toyyibpay
                if (!$data || !is_array($data) || empty($data)) {
                    throw new \Exception('Sistem pembayaran tidak dapat dihubungi. Sila cuba lagi.');
                }

                // Periksa struktur data
                if (!isset($data[0]) || !is_object($data[0]) || !isset($data[0]->BillCode)) {
                    Log::error('Toyyibpay Debug - Invalid data structure:', [
                        'data[0]' => isset($data[0]) ? $data[0] : 'not set',
                        'is_object' => isset($data[0]) ? is_object($data[0]) : 'N/A',
                        'BillCode' => isset($data[0]) && is_object($data[0]) ? (isset($data[0]->BillCode) ? $data[0]->BillCode : 'not set') : 'N/A'
                    ]);
                    throw new \Exception('Sistem pembayaran mengembalikan data yang tidak sah. Sila cuba lagi.');
                }

                $bill_code = $data[0]->BillCode;

                // Debug: Log bill code
                Log::info('Toyyibpay Debug - Bill code:', ['bill_code' => $bill_code]);

                // Cipta transaksi dengan status pending
                Transaction::create([
                    'user_id' => null, // Akan diupdate selepas user dicipta
                    'daftar_id' => $daftar->id,
                    'type' => 'registration',
                    'kelas' => $request->kelas,
                    'harga_kelas' => $request->harga_kelas,
                    'jumlah' => $bayarSekarang,
                    'bill_code' => $bill_code,
                    'status' => 'pending',
                    'tarikh' => now(), // Akan diupdate selepas pembayaran
                ]);

                // Debug: Log redirect URL
                $paymentUrl = ToyyibpayFacade::billPaymentLink($bill_code);
                Log::info('Toyyibpay Debug - Redirect URL:', ['payment_url' => $paymentUrl]);

                // Redirect ke payment link
                return Inertia::location($paymentUrl); // laman luar: buka penuh

            } catch (\Exception $toyyibpayError) {
                Log::error('Toyyibpay Error: ' . $toyyibpayError->getMessage());

                // Hapuskan daftar yang baru dicipta kerana pembayaran gagal
                if (isset($daftar)) {
                    $daftar->delete();
                }

                // Berikan mesej yang lebih spesifik berdasarkan error
                $errorMessage = $toyyibpayError->getMessage();

                // Jika error message sudah dalam Bahasa Melayu, gunakan terus
                if (strpos($errorMessage, 'Sila') !== false || strpos($errorMessage, 'tidak sah') !== false) {
                    // Error message sudah dalam format yang betul
                } else {
                    // Error message masih teknikal, tukar kepada mesej mesra pengguna
                    if (strpos($errorMessage, 'email') !== false || strpos($errorMessage, 'Email') !== false) {
                        $errorMessage = 'Alamat email tidak sah. Sila masukkan email yang betul (contoh: nama@email.com).';
                    } elseif (strpos($errorMessage, 'phone') !== false || strpos($errorMessage, 'Phone') !== false) {
                        $errorMessage = 'Nombor telefon tidak sah. Sila masukkan nombor telefon yang betul.';
                    } elseif (strpos($errorMessage, 'amount') !== false || strpos($errorMessage, 'Amount') !== false) {
                        $errorMessage = 'Jumlah bayaran tidak sah. Sila pilih kelas yang betul.';
                    } elseif (strpos($errorMessage, 'name') !== false || strpos($errorMessage, 'Name') !== false) {
                        $errorMessage = 'Nama tidak sah. Sila masukkan nama yang betul.';
                    } elseif (strpos($errorMessage, 'connection') !== false || strpos($errorMessage, 'timeout') !== false) {
                        $errorMessage = 'Sistem pembayaran tidak dapat dihubungi. Sila cuba lagi dalam beberapa minit.';
                    } else {
                        $errorMessage = 'Sistem pembayaran sedang mengalami masalah teknikal. Sila cuba lagi dalam beberapa minit atau hubungi kami untuk bantuan.';
                    }
                }

                return redirect('/daftar')
                    ->with('error', $errorMessage)
                    ->withInput($request->except('password', 'password_confirmation'));
            }

        } catch (ValidationException $e) {
            // Return dengan error validation yang mesra pengguna
            return redirect('/daftar')->withErrors($e->errors())->withInput($request->except('password', 'password_confirmation'));
        } catch (\Exception $e) {
            Log::error('Error dalam pendaftaran: ' . $e->getMessage());
            return redirect('/daftar')->with('error', 'Ralat dalam pendaftaran. Sila cuba lagi.');
        }
    }
    public function callback(Request $request)
{
    Log::info('Toyyibpay Callback:', $request->all());

    // Return URL hantar `status_id`, callback server Toyyibpay hantar `status`
    $statusId = $request->status_id ?? $request->status;
    $billCode = $request->billcode;
    $daftarId = $request->daftar_id;

    // Update transaction status
    $transaction = Transaction::where('bill_code', $billCode)->first();

    if ($transaction) {
        if ($statusId == 1 && $this->isBillPaid($billCode)) {
            // Payment successful (disahkan dengan Toyyibpay)
            $transaction->update([
                'status' => 'success',
                'tarikh' => now()
            ]);

            // Update daftar status
            $daftar = Daftar::find($transaction->daftar_id);
            if ($daftar) {
                $daftar->update(['status' => 'paid']);

                // HANYA create user kalau transaction type ialah 'registration'
                if ($transaction->type === 'registration') {
                    // Check if user already exists
                    // Bayaran baki sudah ada pemilik: jangan buka akaun kedua walaupun email akaun sudah ditukar
                    $user = $transaction->user ?? User::where('email', $daftar->guardian_email)->first();

                    if (!$user) {
                        $user = User::create([
                            'name' => $daftar->guardian_first_name . ' ' . ($daftar->guardian_last_name ?? ''),
                            'email' => $daftar->guardian_email,
                            'ic' => User::icBebas($daftar->guardian_ic),
                            // Sudah di-hash semasa mendaftar
                            'password' => $daftar->password ?: Str::random(32),
                            'role' => 'user',
                        ]);
                    }

                    // Update transaction with user_id
                    $transaction->update(['user_id' => $user->id]);

                    // Akaun sudah ada, jadi salinan password dalam pendaftaran tidak diperlukan lagi
                    Daftar::whereKey($daftar->id)->toBase()->update(['password' => '']);

                    // 3. Cipta rekod Pelajar untuk QR Code
                    $exists = Pelajar::where('daftar_id', $daftar->id)->exists();
                    if (!$exists) {
                        $kelasRecord = \App\Models\Kelas::where('nama', $daftar->kelas)->first();
                        Pelajar::create([
                            'nama' => $daftar->student_name,
                            'kelas' => $daftar->kelas,
                            'kelas_id' => $kelasRecord?->id, // Link kan ke table kelas
                            'daftar_id' => $daftar->id,
                        ]);
                    }
                }
            }

            // Page resit: buka PDF atau simpan ke WhatsApp sendiri (percuma, tanpa API)
            return redirect()->temporarySignedRoute('bayaran.berjaya', now()->addDay(), ['transaction' => $transaction->id]);

        } else {
            // 3 = gagal. Status lain kekal pending, dan bayaran yang sudah berjaya tidak diubah.
            if ($statusId == 3 && $transaction->status !== 'success') {
                $transaction->update(['status' => 'failed']);
            }

            if ($transaction->type !== 'registration' || $transaction->user_id) {
                return redirect('/dashboard')->with('error', 'Pembayaran belum berjaya. Sila cuba lagi.');
            }

            return redirect('/daftar')
                ->with('error', 'Pembayaran tidak berjaya. Sila cuba lagi.')
                ->withInput($request->except('password', 'password_confirmation'));
        }
    }

    return redirect('/daftar')->with('error', 'Transaksi tidak dijumpai.');
}

public function redirectPayment($bill_code)
{
    try {
        $paymentUrl = ToyyibpayFacade::billPaymentLink($bill_code);
        return redirect($paymentUrl);
    } catch (\Exception $e) {
        Log::error('Error redirecting to Toyyibpay: ' . $e->getMessage());
        return redirect('/login')->with('error', 'Pautan pembayaran tidak sah atau telah tamat tempoh.');
    }
}

    /**
     * Tanya Toyyibpay terus sama ada bill ni betul-betul dah dibayar.
     * Supaya orang tak boleh palsukan URL callback (?status_id=1).
     */
    private function isBillPaid(?string $billCode): bool
    {
        if (! $billCode) {
            return false;
        }

        if (SimulasiBayaran::aktif()) {
            return SimulasiBayaran::sudahBayar($billCode);
        }

        $host = config('toyyibpay.sandbox') ? 'https://dev.toyyibpay.com' : 'https://toyyibpay.com';

        try {
            $response = \Illuminate\Support\Facades\Http::asForm()->post($host . '/index.php/api/getBillTransactions', [
                'billCode' => $billCode,
                'billpaymentStatus' => 1,
            ]);

            // Ada rekod bayaran berjaya = sah
            return $response->successful() && count($response->json() ?? []) > 0;
        } catch (\Exception $e) {
            Log::error('Gagal sahkan bayaran Toyyibpay: ' . $e->getMessage());
            return false;
        }
    }
}
