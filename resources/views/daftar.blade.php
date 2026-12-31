<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Pusat Tuisyen Akademik Terbilang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a62dd69ab2.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #f8fbff; }
        
        /* Animation untuk card terpilih */
        .card-radio:checked + .card-content {
            border-color: #0284c7;
            background-color: #f0f9ff;
            transform: scale(1.02);
            box-shadow: 0 20px 25px -5px rgb(2 132 199 / 0.1);
        }
        .card-radio:checked + .card-content .check-badge { display: flex; }
        .card-radio:checked + .card-content .price-tag { color: #0284c7; }
        .sticky-spacer { padding-bottom: 120px; }
        .step { display: none; }
        .step.active { display: block; }
    </style>
</head>
<body class="pb-20">

<div class="bg-indigo-900 text-white p-8 pb-24 rounded-b-[50px] shadow-lg">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-4">
                <button type="button" id="back-link" onclick="prevStep()" class="hidden bg-white/20 hover:bg-white/30 backdrop-blur-md w-10 h-10 rounded-xl flex items-center justify-center transition-all border border-white/30 shadow-sm active:scale-90">
                    <i class="fa-solid fa-chevron-left text-white text-sm"></i>
                </button>
                <div id="step-label" class="text-[10px] font-black opacity-70 uppercase tracking-[0.2em]">Langkah 1 / 3</div>
            </div>
            <div class="flex gap-1" id="progress-bars">
                <div class="w-8 h-1 bg-white rounded-full"></div>
                <div class="w-8 h-1 bg-white/30 rounded-full transition-all duration-300"></div>
                <div class="w-8 h-1 bg-white/30 rounded-full transition-all duration-300"></div>
            </div>
        </div>
        <h1 id="main-title" class="text-2xl font-black mb-1 text-center">Pilih Kelas 2026</h1>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 -mt-16">
    
    @if(session('error'))
        <div class="mb-4 p-4 rounded-2xl bg-red-100 text-red-800 border border-red-200 max-w-md mx-auto">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        </div>
    @endif
    
    @if(session('success'))
        <div class="mb-4 p-4 rounded-2xl bg-green-100 text-green-800 border border-green-200 max-w-md mx-auto">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif
    
    @if($errors->any())
        <div class="mb-4 p-3 rounded-2xl bg-red-100 text-red-800 border border-red-200 max-w-md mx-auto">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/daftar" method="POST" id="registration-form" class="space-y-6">
        @csrf
        
        <!-- STEP 1: Pilih Jenis Pendaftaran & Kelas -->
        <div class="step active" id="step-1">
            <!-- Jenis Pendaftaran -->
            <div class=" max-w-md mx-auto mb-8 space-y-3 md:grid-cols-2">
                <label class="text-[11px] font-black text-white md:text-gray-400 uppercase tracking-widest ml-2 block">Pilih Status</label>
                
                <label class="block cursor-pointer" onclick="updatePaymentInfo('online')">
                    <input type="radio" name="payment_method" value="online" class="hidden card-radio" checked>
                    <div class="card-content flex items-center p-4 bg-white rounded-3xl border-2 border-transparent shadow-sm transition-all">
                        <div class="w-12 h-12 bg-sky-100 rounded-2xl flex items-center justify-center text-sky-600 mr-4">
                            <i class="fa-solid fa-user-plus text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800">Pelajar Baru</h3>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">Bayar RM30 (Pendaftaran) & Daftar Akaun</p>
                        </div>
                    </div>
                </label>

                <label class="block cursor-pointer" onclick="updatePaymentInfo('manual')">
                    <input type="radio" name="payment_method" value="manual" class="hidden card-radio">
                    <div class="card-content flex items-center p-4 bg-white rounded-3xl border-2 border-transparent shadow-sm transition-all">
                        <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600 mr-4">
                            <i class="fa-solid fa-users text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800">Pelajar Sedia Ada</h3>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">Terus Daftar Akaun (Tiada bayaran pendaftaran)</p>
                        </div>
                    </div>
                </label>
            </div>

            <!-- Pilih Kelas -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                @php
                    $kelasList = [
                        [
                            'label' => 'Kelas Membaca',
                            'harga' => 180,
                            'desc' => ['✓ <strong class="text-gray-600 font-extrabold text-xl">RM30</strong>/ Pendaftaran',
                                  '✓ <strong class="text-gray-600 font-extrabold text-xl">2jam</strong>/ Seminggu',
                                   '✓ <strong class="text-gray-600 font-extrabold text-xl">RM70</strong>/ Buku & Modul',
                                    '✓ <strong class="text-gray-600 font-extrabold text-xl">RM80</strong>/Bulan ',
                                    ' <strong class="text-gray-600 font-extrabold text-xl">Sabtu</strong>/8.30-10.30AM ']
                        ],
                        [
                            'label' => 'Tahun 3 & 4',
                            'harga' => 230,
                            'desc' => [ 
                                '✓ <strong class="text-gray-600 font-extrabold text-xl">RM30</strong>/ Pendaftaran',
                                  '✓ <strong class="text-gray-600 font-extrabold text-xl">4jam</strong>/ Seminggu',
                                   '✓ <strong class="text-gray-600 font-extrabold text-xl">RM100</strong>/ Buku & Modul',
                                    '✓ <strong class="text-gray-600 font-extrabold text-xl">RM100</strong>/Bulan ',
                                       ' <strong class="text-gray-600 font-extrabold text-xl">Isnin:BM & MT</strong>/8-10PM ',
                                       ' <strong class="text-gray-600 font-extrabold text-xl">Selasa: BI & SN</strong>/8-10PM ']
                        ],
                        [
                            'label' => 'Tahun 5 & 6',
                            'harga' => 250,
                            'desc' => ['✓ <strong class="text-gray-600 font-extrabold text-xl">RM30</strong>/ Pendaftaran',
                                  '✓ <strong class="text-gray-600 font-extrabold text-xl">4jam</strong>/ Seminggu',
                                   '✓ <strong class="text-gray-600 font-extrabold text-xl">RM100</strong>/ Buku & Modul',
                                    '✓ <strong class="text-gray-600 font-extrabold text-xl">RM120</strong>/Bulan ',
                                     ' <strong class="text-gray-600 font-extrabold text-xl">Khamis:BI & SN</strong>/8-10PM ',
                                       ' <strong class="text-gray-600 font-extrabold text-xl">Jumaat: BM & MT</strong>/8-10PM ']
                        ],
                        [
                            'label' => 'Tingkatan 1',
                            'harga' => 190,
                            'desc' => ['✓ <strong class="text-gray-600 font-extrabold text-xl">RM30</strong>/ Pendaftaran',
                                  
                                   '✓ <strong class="text-gray-600 font-extrabold text-xl">RM80</strong>/ Buku & Modul',
                                    '✓ <strong class="text-gray-600 font-extrabold text-xl">RM80</strong> 2 Subjek/Bulan ',
                                    ' <strong class="text-gray-600 font-extrabold text-xl">Sabtu: BI & MT</strong>/8.30-10.30AM']
                        ],
                        [
                            'label' => 'Tingkatan 2 & 3',
                            'harga' => 190,
                            'desc' => ['✓ <strong class="text-gray-600 font-extrabold text-xl">RM30</strong>/ Pendaftaran',
                                  
                                   '✓ <strong class="text-gray-600 font-extrabold text-xl">RM80</strong>/ Buku & Modul',
                                      '✓ <strong class="text-gray-600 font-extrabold text-xl">RM80</strong> 2 Subjek/Bulan ',
                                    ' <strong class="text-gray-600 font-extrabold text-xl">Sabtu: BI & MT</strong>/10.30-12.30PM']
                        ],
                        [
                            'label' => 'Tingkatan 4 & 5',
                            'harga' => 230,
                            'desc' => ['✓ <strong class="text-gray-600 font-extrabold text-xl">RM30</strong>/ Pendaftaran',
                                 
                                   '✓ <strong class="text-gray-600 font-extrabold text-xl">RM100</strong>/ Buku & Modul',
                                   '✓ <strong class="text-gray-600 font-extrabold text-xl">RM100</strong>/ 2 Subjek/Bulan',
                                    ' <strong class="text-gray-600 font-extrabold text-xl">Rabu:BI & SN</strong>/8-10PM ',
                                       ' <strong class="text-gray-600 font-extrabold text-xl">Sabtu:MT</strong>/8-10PM ']
                        ],
                    ];
                @endphp

                @foreach($kelasList as $index => $kelas)
                @php
                    $colors = ['bg-amber-500', 'bg-sky-500', 'bg-blue-600', 'bg-indigo-600', 'bg-emerald-600', 'bg-rose-600'];
                    $bgColor = $colors[$index % count($colors)];
                    
                    // Extract values from desc
                    $pendaftaran = 30;
                    $modul = 70;
                    $yuran = 80;
                    $jadual = 'Sabtu / 8.30am - 10.30am';
                    
                    if ($kelas['label'] == 'Tahun 3 & 4') {
                        $modul = 100;
                        $yuran = 100;
                        $jadual = 'Isnin & Selasa / 8.00pm - 10.00pm';
                    } elseif ($kelas['label'] == 'Tahun 5 & 6') {
                        $modul = 100;
                        $yuran = 120;
                        $jadual = 'Khamis & Jumaat / 8.00pm - 10.00pm';
                    } elseif ($kelas['label'] == 'Tingkatan 1') {
                        $modul = 80;
                        $yuran = 80;
                        $jadual = 'Sabtu / 8.30am - 10.30am';
                    } elseif ($kelas['label'] == 'Tingkatan 2 & 3') {
                        $modul = 80;
                        $yuran = 80;
                        $jadual = 'Sabtu / 10.30am - 12.30pm';
                    } elseif ($kelas['label'] == 'Tingkatan 4 & 5') {
                        $modul = 100;
                        $yuran = 100;
                        $jadual = 'Rabu & Sabtu / 8.00pm - 10.00pm';
                    }
                @endphp
                <label class="cursor-pointer group">
                    <input type="radio" name="kelas" value="{{ $kelas['label'] }}" class="hidden card-radio kelas-radio" required onchange="updateHarga()">
                    <div class="card-content relative bg-white border-2 border-transparent rounded-[35px] shadow-md p-6 transition-all duration-300 h-full flex flex-col">
                        
                        <div class="check-badge absolute top-5 right-5 hidden w-7 h-7 bg-sky-600 text-white rounded-full items-center justify-center shadow-lg border-2 border-white z-10">
                            <i class="fa-solid fa-check text-xs"></i>
                        </div>

                        <div class="flex items-center gap-4 mb-5">
                            <div class="{{ $bgColor }} text-white w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg transform group-hover:rotate-6 transition-transform">
                                <i class="fa-solid fa-book-open text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-gray-800 leading-tight">{{ $kelas['label'] }}</h3>
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sesi 2026</span>
                            </div>
                        </div>

                        <div class="space-y-2 mb-6 flex-1">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500 font-semibold">Pendaftaran</span>
                                <span class="text-gray-800 font-bold text-xs">RM{{ $pendaftaran }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500 font-semibold">Buku & Modul</span>
                                <span class="text-gray-800 font-bold text-xs">RM{{ $modul }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500 font-semibold">Yuran Bulanan</span>
                                <span class="text-gray-800 font-bold text-xs">RM{{ $yuran }}</span>
                            </div>
                            <div class="pt-3 border-t border-dashed border-gray-100 flex justify-between items-center">
                                <span class="text-sky-600 font-black text-xs uppercase italic">Jadual Masa</span>
                                <div class="text-right">
                                    <p class="text-[11px] font-bold text-gray-700">{{ explode(' / ', $jadual)[0] }}</p>
                                    <p class="text-[10px] font-medium text-gray-400">{{ explode(' / ', $jadual)[1] ?? '' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 -mx-6 -mb-6 p-4 mt-auto flex flex-col rounded-b-[35px] border-t border-gray-50 group-hover:bg-sky-50 transition-colors">
                            <div class="flex justify-between items-center w-full">
                                <span id="payment-label-{{ $index }}" class="text-[10px] font-black text-sky-600 uppercase tracking-widest ml-2">Bayar Sekarang (Full Package)</span>
                                <span id="payment-price-{{ $index }}" class="price-tag text-2xl font-black text-sky-600 transition-colors">RM{{ $kelas['harga'] }}</span>
                            </div>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>

            <!-- Hidden inputs untuk harga -->
            <input type="hidden" name="harga_kelas" id="harga_kelas">

            
        </div>

        <!-- STEP 2: Maklumat Pelajar -->
        <div class="step" id="step-2">
            <div class="max-w-md mx-auto space-y-5">
                
                <div class="bg-sky-50 p-4 rounded-2xl border border-sky-100 mb-6">
                    <h2 class="text-sm font-black text-sky-800 uppercase italic flex items-center gap-2">
                        <i class="fa-solid fa-user-graduate"></i> Maklumat Pelajar
                    </h2>
                    <p class="text-[10px] text-sky-600 font-bold uppercase tracking-tighter">Sila isi maklumat anak/jagaan anda</p>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">Nama Penuh Pelajar</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-id-card text-sky-500 text-sm"></i>
                        </div>
                        <input type="text" name="student_name" value="{{ old('student_name') }}" placeholder="CONTOH: MUHAMMAD ALI BIN AHMAD" 
                            class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-sky-500 focus:ring-0 shadow-sm font-bold text-gray-700 placeholder:text-gray-300 transition-all uppercase {{ $errors->has('student_name') ? 'border-red-500' : '' }}" required>
                    </div>
                    @if($errors->has('student_name'))
                        <p class="text-red-500 text-sm mt-1">{{ $errors->first('student_name') }}</p>
                    @endif
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">No. MyKid / IC</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-fingerprint text-sky-500 text-sm"></i>
                        </div>
                        <input type="number" name="mykid" value="{{ old('mykid') }}" placeholder="CONTOH: 150102101234" 
                            class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-sky-500 focus:ring-0 shadow-sm font-bold text-gray-700 placeholder:text-gray-300 transition-all {{ $errors->has('mykid') ? 'border-red-500' : '' }}" required>
                    </div>
                    @if($errors->has('mykid'))
                        <p class="text-red-500 text-sm mt-1">{{ $errors->first('mykid') }}</p>
                    @endif
                </div>

                

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">Umur (2026)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fa-solid fa-cake-candles text-sky-500 text-sm"></i>
                            </div>
                            <select name="umur" class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-sky-500 focus:ring-0 shadow-sm font-bold text-gray-700 appearance-none transition-all {{ $errors->has('darjah') ? 'border-red-500' : '' }}" required>
                                <option value="">Pilih</option>
                                <option value="5 Tahun" {{ old('umur') == '5 Tahun' ? 'selected' : '' }}>5 TAHUN</option>
                                <option value="6 Tahun" {{ old('umur') == '6 Tahun' ? 'selected' : '' }}>6 TAHUN</option>
                                <option value="7 Tahun" {{ old('umur') == '7 Tahun' ? 'selected' : '' }}>7 TAHUN</option>
                                <option value="8 Tahun" {{ old('umur') == '8 Tahun' ? 'selected' : '' }}>8 TAHUN</option>
                                <option value="9 Tahun" {{ old('umur') == '9 Tahun' ? 'selected' : '' }}>9 TAHUN</option>
                                <option value="10 Tahun" {{ old('umur') == '10 Tahun' ? 'selected' : '' }}>10 TAHUN</option>
                                <option value="11 Tahun" {{ old('umur') == '11 Tahun' ? 'selected' : '' }}>11 TAHUN</option>
                                <option value="12 Tahun" {{ old('umur') == '12 Tahun' ? 'selected' : '' }}>12 TAHUN</option>
                                <option value="13 Tahun" {{ old('umur') == '13 Tahun' ? 'selected' : '' }}>13 TAHUN</option>
                                <option value="14 Tahun" {{ old('umur') == '14 Tahun' ? 'selected' : '' }}>14 TAHUN</option>
                                <option value="15 Tahun" {{ old('umur') == '15 Tahun' ? 'selected' : '' }}>15 TAHUN</option>
                                <option value="16 Tahun" {{ old('umur') == '16 Tahun' ? 'selected' : '' }}>16 TAHUN</option>
                                <option value="17 Tahun" {{ old('umur') == '17 Tahun' ? 'selected' : '' }}>17 TAHUN</option>
                                <option value="Lain" {{ old('umur') == 'Lain' ? 'selected' : '' }}>LAIN-LAIN</option>
                            </select>
                        </div>
                        @if($errors->has('umur'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('umur') }}</p>
                        @endif
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">Jantina</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fa-solid fa-venus-mars text-sky-500 text-sm"></i>
                            </div>
                            <select name="gender" class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-sky-500 focus:ring-0 shadow-sm font-bold text-gray-700 appearance-none transition-all {{ $errors->has('gender') ? 'border-red-500' : '' }}" required>
                                <option value="">Pilih</option>
                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>LELAKI</option>
                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>PEREMPUAN</option>
                            </select>
                        </div>
                        @if($errors->has('gender'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('gender') }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- STEP 3: Maklumat Penjaga -->
        <div class="step" id="step-3">
            <div class="max-w-md mx-auto space-y-5">
                
                <div class="bg-emerald-50 p-4 rounded-2xl border border-emerald-100 mb-6">
                    <h2 class="text-sm font-black text-emerald-800 uppercase italic flex items-center gap-2">
                        <i class="fa-solid fa-user-shield"></i> Maklumat Penjaga
                    </h2>
                    <p class="text-[10px] text-emerald-600 font-bold uppercase tracking-tighter">Maklumat perhubungan kecemasan & urusan rasmi</p>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">Nama Penuh Penjaga</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-user text-emerald-500 text-sm"></i>
                        </div>
                        <input type="text" name="guardian_first_name" value="{{ old('guardian_first_name') }}" placeholder="NAMA PENUH" 
                            class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-emerald-500 focus:ring-0 shadow-sm font-bold text-gray-700 placeholder:text-gray-300 transition-all uppercase {{ $errors->has('guardian_first_name') ? 'border-red-500' : '' }}" required>
                    </div>
                    @if($errors->has('guardian_first_name'))
                        <p class="text-red-500 text-sm mt-1">{{ $errors->first('guardian_first_name') }}</p>
                    @endif
                </div>
                <div class="space-y-1.5">
                    <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">Alamat / Kediaman Pelajar</label>
                    <div class="relative">
                        <div class="absolute inset-top-0 left-0 pl-4 pt-4 flex items-start pointer-events-none">
                            <i class="fa-solid fa-location-dot text-sky-500 text-sm"></i>
                        </div>
                        <textarea name="alamat" rows="2" value="{{ old('alamat') }}" placeholder="ALAMAT LENGKAP" 
                            class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-sky-500 focus:ring-0 shadow-sm font-bold text-gray-700 placeholder:text-gray-300 transition-all uppercase {{ $errors->has('alamat') ? 'border-red-500' : '' }}" required></textarea>
                    </div>
                    @if($errors->has('alamat'))
                        <p class="text-red-500 text-sm mt-1">{{ $errors->first('alamat') }}</p>
                    @endif
                </div>

                 <div class="space-y-1.5">
                    <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">No. Telefon (WhatsApp)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-phone text-emerald-500 text-sm"></i>
                        </div>
                        <input type="tel" name="guardian_mobile" value="{{ old('guardian_mobile') }}" placeholder="CONTOH: 0123456789" 
                            class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-emerald-500 focus:ring-0 shadow-sm font-bold text-gray-700 placeholder:text-gray-300 transition-all {{ $errors->has('guardian_mobile') ? 'border-red-500' : '' }}" required>
                    </div>
                    @if($errors->has('guardian_mobile'))
                        <p class="text-red-500 text-sm mt-1">{{ $errors->first('guardian_mobile') }}</p>
                    @endif
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-envelope text-emerald-500 text-sm"></i>
                        </div>
                        <input type="email" name="guardian_email" value="{{ old('guardian_email') }}" placeholder="CONTOH: ALI@GMAIL.COM" 
                            class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-emerald-500 focus:ring-0 shadow-sm font-bold text-gray-700 placeholder:text-gray-300 transition-all {{ $errors->has('guardian_email') ? 'border-red-500' : '' }}" required>
                    </div>
                    @if($errors->has('guardian_email'))
                        <p class="text-red-500 text-sm mt-1">{{ $errors->first('guardian_email') }}</p>
                    @endif
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-emerald-500 text-sm"></i>
                        </div>
                        <input type="password" name="password" placeholder="MINIMUM 8 AKSARA" 
                            class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-emerald-500 focus:ring-0 shadow-sm font-bold text-gray-700 placeholder:text-gray-300 transition-all {{ $errors->has('password') ? 'border-red-500' : '' }}" required>
                    </div>
                    @if($errors->has('password'))
                        <p class="text-red-500 text-sm mt-1">{{ $errors->first('password') }}</p>
                    @endif
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">Pengesahan Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-emerald-500 text-sm"></i>
                        </div>
                        <input type="password" name="password_confirmation" placeholder="TAIP SEMULA PASSWORD" 
                            class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-emerald-500 focus:ring-0 shadow-sm font-bold text-gray-700 placeholder:text-gray-300 transition-all {{ $errors->has('password_confirmation') ? 'border-red-500' : '' }}" required>
                    </div>
                    @if($errors->has('password_confirmation'))
                        <p class="text-red-500 text-sm mt-1">{{ $errors->first('password_confirmation') }}</p>
                    @endif
                </div>

               
            </div>
        </div>
    </form>
</div>

<!-- Sticky Bottom Button -->
<div class="fixed bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-white via-white to-transparent z-50">
    <div class="max-w-md mx-auto">
        <button type="button" onclick="handleNextOrSubmit()" id="main-action-btn" class="w-full bg-indigo-900 text-white font-black py-5 rounded-3xl shadow-2xl shadow-indigo-950 active:scale-95 transition-all flex items-center justify-center gap-3 border-b-4 border-indigo-950">
            <span id="btn-text">TERUSKAN</span>
            <i class="fa-solid fa-arrow-right text-sm" id="btn-icon"></i>
        </button>
    </div>
</div>

<script>
// Update harga kelas function (dari code asal)
const hargaKelas = {
    'Kelas Membaca': 180,
    'Tingkatan 1': 190,
    'Tahun 3 & 4': 230,
    'Tahun 5 & 6': 250,
    'Tingkatan 2 & 3': 190,
    'Tingkatan 4 & 5': 230,
};

function updatePaymentInfo(method) {
    const labels = document.querySelectorAll('[id^="payment-label-"]');
    const prices = document.querySelectorAll('[id^="payment-price-"]');
    
    // Original prices definition for JS
    const originalPrices = [
        {harga: 180}, {harga: 230}, {harga: 250}, {harga: 190}, {harga: 190}, {harga: 230}
    ];

    if (method === 'online') {
        labels.forEach(label => label.innerText = 'Bayar Sekarang (Full Package)');
        prices.forEach((price, idx) => {
            price.innerText = 'RM' + originalPrices[idx].harga;
            price.classList.remove('text-gray-400');
            price.classList.add('text-sky-600');
        });
    } else {
        labels.forEach(label => label.innerText = 'Bayar Kemudian di Dashboard');
        prices.forEach(price => {
            price.innerText = 'RM0';
            price.classList.remove('text-sky-600');
            price.classList.add('text-gray-400');
        });
    }
}

function updateHarga() {
    let kelas = '';
    const radios = document.getElementsByClassName('kelas-radio');
    
    for (let i = 0; i < radios.length; i++) {
        if (radios[i].checked) {
            kelas = radios[i].value;
            break;
        }
    }
    
    let harga = hargaKelas[kelas] || 0;
    document.getElementById('harga_kelas').value = harga;
}

// Multi-step navigation
let currentStep = 1;

function updateUI() {
    const bars = document.querySelectorAll('#progress-bars div');
    const backBtn = document.getElementById('back-link');
    const btnText = document.getElementById('btn-text');
    const btnIcon = document.getElementById('btn-icon');
    const stepLabel = document.getElementById('step-label');
    const mainTitle = document.getElementById('main-title');

    // Update Progress Bar
    bars.forEach((bar, index) => {
        if (index < currentStep) {
            bar.className = "w-8 h-1 bg-white rounded-full transition-all";
        } else {
            bar.className = "w-8 h-1 bg-white/30 rounded-full transition-all";
        }
    });

    // Show/Hide back button
    currentStep > 1 ? backBtn.classList.remove('hidden') : backBtn.classList.add('hidden');

    // Update titles and button text
    if (currentStep === 1) {
        stepLabel.innerText = "Langkah 1 / 3";
        mainTitle.innerText = "Pilih Kelas 2026";
        btnText.innerText = "TERUSKAN";
        btnIcon.className = "fa-solid fa-arrow-right text-sm";
    } else if (currentStep === 2) {
        stepLabel.innerText = "Langkah 2 / 3";
        mainTitle.innerText = "MAKLUMAT PELAJAR";
        btnText.innerText = "TERUSKAN";
        btnIcon.className = "fa-solid fa-arrow-right text-sm";
    } else if (currentStep === 3) {
        stepLabel.innerText = "Langkah 3 / 3";
        mainTitle.innerText = "MAKLUMAT PENJAGA";
        btnText.innerText = "HANTAR PENDAFTARAN";
        btnIcon.className = "fa-solid fa-paper-plane text-sm";
    }
    
    window.scrollTo(0, 0);
}

function validateStep1() {
    const kelas = document.querySelector('input[name="kelas"]:checked');
  
    if (!kelas) {
        Swal.fire({ 
            icon: 'warning', 
            title: 'Pilih Kelas', 
            text: 'Sila pilih satu kelas dahulu!', 
            confirmButtonColor: '#312e81'
        });
        return false;
    }
 
    
    return true;
}

function validateStep2() {
    const nama = document.querySelector('input[name="student_name"]').value.trim();
    const mykid = document.querySelector('input[name="mykid"]').value.trim();
    
    const umur = document.querySelector('select[name="umur"]').value;
    const jantina = document.querySelector('select[name="gender"]').value;
    
    if (!nama) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Nama Kosong', 
            text: 'Sila isi nama penuh pelajar.', 
            confirmButtonColor: '#312e81'
        });
        return false;
    }
    
    if (!mykid) {
        Swal.fire({ 
            icon: 'error', 
            title: 'MyKID/IC', 
            text: 'Sila isi nombor MyKID atau IC.', 
            confirmButtonColor: '#312e81'
        });
        return false;
    }
    
    
    
    if (!umur) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Umur', 
            text: 'Sila pilih umur pelajar.', 
            confirmButtonColor: '#312e81'
        });
        return false;
    }
    
    if (!jantina) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Jantina', 
            text: 'Sila pilih jantina pelajar.', 
            confirmButtonColor: '#312e81'
        });
        return false;
    }
    
    return true;
}

function validateStep3() {
    const namaPenjaga = document.querySelector('input[name="guardian_first_name"]').value.trim();
    const email = document.querySelector('input[name="guardian_email"]').value.trim();
    const password = document.querySelector('input[name="password"]').value;
    const alamat = document.querySelector('textarea[name="alamat"]').value.trim();
    const passwordConfirm = document.querySelector('input[name="password_confirmation"]').value;
    const noTel = document.querySelector('input[name="guardian_mobile"]').value.trim();
    
    if (!namaPenjaga) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Nama Penjaga', 
            text: 'Sila isi nama penuh penjaga.', 
            confirmButtonColor: '#312e81'
        });
        return false;
    }
    if (!alamat) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Alamat', 
            text: 'Sila isi alamat kediaman pelajar.', 
            confirmButtonColor: '#312e81'
        });
        return false;
    }
    if (!email) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Email', 
            text: 'Sila isi alamat email.', 
            confirmButtonColor: '#312e81'
        });
        return false;
    }
    
    if (!password || password.length < 3) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Password', 
            text: 'Password mestilah sekurang-kurangnya 8 aksara.', 
            confirmButtonColor: '#312e81'
        });
        return false;
    }
    
    if (password !== passwordConfirm) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Password Tidak Sama', 
            text: 'Pengesahan password tidak sepadan.', 
            confirmButtonColor: '#312e81'
        });
        return false;
    }
    
    if (!noTel) {
        Swal.fire({ 
            icon: 'error', 
            title: 'No. Telefon', 
            text: 'Sila isi nombor telefon.', 
            confirmButtonColor: '#312e81'
        });
        return false;
    }
    
    return true;
}

function handleNextOrSubmit() {
    if (currentStep === 1) {
        if (!validateStep1()) return;
        
        document.getElementById('step-1').classList.remove('active');
        document.getElementById('step-2').classList.add('active');
        currentStep = 2;
        updateUI();
    } 
    else if (currentStep === 2) {
        if (!validateStep2()) return;
        
        document.getElementById('step-2').classList.remove('active');
        document.getElementById('step-3').classList.add('active');
        currentStep = 3;
        updateUI();
    } 
    else if (currentStep === 3) {
        if (!validateStep3()) return;
        
        // Submit the form
        Swal.fire({ 
            icon: 'info',
            title: 'Menghantar...', 
            text: 'Pendaftaran anda sedang diproses.',
            showConfirmButton: false,
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        document.getElementById('registration-form').submit();
    }
}

function prevStep() {
    if (currentStep === 2) {
        document.getElementById('step-2').classList.remove('active');
        document.getElementById('step-1').classList.add('active');
        currentStep = 1;
    } else if (currentStep === 3) {
        document.getElementById('step-3').classList.remove('active');
        document.getElementById('step-2').classList.add('active');
        currentStep = 2;
    }
    updateUI();
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateUI();
    
    // Add event listeners to kelas radio buttons
    const radios = document.getElementsByClassName('kelas-radio');
    for (let i = 0; i < radios.length; i++) {
        radios[i].addEventListener('change', updateHarga);
    }
});
</script>

</body>
</html>