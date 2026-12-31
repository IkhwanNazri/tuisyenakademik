<x-app-layout>
    <div class="py-6 bg-slate-50 min-h-screen font-sans">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- HEADER WITH BACK BUTTON -->
            <div class="flex items-center justify-between py-2">
                <div class="flex items-center gap-4">
                    <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-slate-600 hover:bg-slate-100 transition-all shadow-sm">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div>
                        <p class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em] mb-1">Portal Pembayaran</p>
                        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Bayaran Yuran</h2>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-[25px] flex items-center gap-4">
                    <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center"><i class="fa-solid fa-check"></i></div>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-100 text-red-700 px-6 py-4 rounded-[25px] flex items-center gap-4">
                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center"><i class="fa-solid fa-exclamation"></i></div>
                    <span class="font-bold text-sm">{{ session('error') }}</span>
                </div>
            @endif

            <!-- STUDENT INFO CARD -->
            @foreach($anak as $a)
            <div class="bg-slate-700 rounded-[32px] p-6 text-white">
                <h3 class="text-2xl font-black">{{ $a['nama'] }}</h3>
                <p class="mt-1 text-sm">{{ $a['kelas'] }}, yuran RM {{ number_format($a['yuran'], 2) }} sebulan</p>
            </div>
            @endforeach

            <!-- PAYMENT FORM -->
            <div class="bg-white rounded-[40px] p-8 shadow-sm border border-slate-100">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                    </div>
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest">Portal Bayaran</h3>
                </div>

                @if($anak->isNotEmpty())
                @php
                    $yuranBulanan = $anak->first()['yuran'];
                    $minimumPayment = $yuranBulanan / 2;
                @endphp
                
                <form action="{{ route('pay.yuran') }}" method="POST" id="payment-form" class="space-y-6">
                    @csrf
                    <div class="space-y-2">
                        <label for="anak-select" class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-2">Pelajar</label>
                        <select name="daftar_id" id="anak-select" class="block w-full px-5 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-indigo-500 font-bold text-xs text-slate-700" onchange="tukarAnak()">
                            @foreach($anak as $a)
                                <option value="{{ $a['daftar_id'] }}" data-minimum="{{ $a['yuran'] / 2 }}">{{ $a['nama'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" id="yuran-bulanan" value="{{ $yuranBulanan }}">
                    <input type="hidden" id="minimum-payment" value="{{ $minimumPayment }}">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-2">Jenis Bayaran</label>
                            <select name="type" id="payment-type" class="block w-full px-5 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-indigo-500 font-bold text-xs text-slate-700 transition-all appearance-none" required onchange="toggleMonthSelect()">
                                <option value="monthly">Yuran Bulanan</option>
                                <option value="module">Buku & Modul</option>
                                <option value="other">Pendaftaran / Lain-lain</option>
                            </select>
                        </div>

                        <div id="month-select-container" class="space-y-2">
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-2">Bulan</label>
                            <select name="bulan" id="month-select" class="block w-full px-5 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-indigo-500 font-bold text-xs text-slate-700 transition-all appearance-none">
                                @foreach($months as $m)
                                    <option value="{{ $m }}" @selected($m === $bulanIni)>{{ $m }}</option>
                                @endforeach
                            </select>
                            <select name="tahun" aria-label="Tahun" class="block w-full px-5 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-2 focus:ring-indigo-500 font-bold text-xs text-slate-700">
                                @foreach([$tahunIni - 1, $tahunIni, $tahunIni + 1] as $t)
                                    <option value="{{ $t }}" @selected($t === $tahunIni)>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="bg-indigo-50/50 p-8 px-6 rounded-[35px] text-center border-2 border-dashed border-indigo-100">
                        <label class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-4 block">Amaun Yang Dibayar (RM)</label>
                        <div class="flex items-center justify-center gap-2">
                            <span class="text-2xl font-black text-gray-900">RM</span>
                            <input type="number" 
                                name="amount" 
                                id="amount-input" 
                                step="0.01" 
                                placeholder="0.00"
                                min="{{ $minimumPayment }}"
                                class="w-full bg-transparent border-none focus:ring-0 font-black text-2xl text-slate-900 text-center placeholder:text-slate-100 p-0" 
                                required
                                oninput="validateAmount()">
                        </div>
                        
                        <!-- Minimum Payment Notice -->
                        <div id="minimum-notice" class="mt-4">
                            <p class="text-[8px] font-bold text-indigo-400 px-4 py-1.5 bg-white rounded-full inline-block">
                                Minimum bayaran: <span id="minimum-papar" class="font-black text-indigo-600">RM {{ number_format($minimumPayment, 2) }}</span> (separuh dari yuran bulanan)
                            </p>
                        </div>
                        
                        <!-- Error Message (Hidden by default) -->
                        <div id="amount-error" class="mt-3 hidden">
                            <p class="text-[9px] font-black text-red-500 px-4 py-2 bg-red-50 rounded-full inline-flex items-center gap-2">
                                <i class="fa-solid fa-exclamation-circle"></i>
                                <span>Amaun minimum adalah RM <span id="min-amount-display">{{ number_format($minimumPayment, 2) }}</span></span>
                            </p>
                        </div>
                        
                        <!-- Success Message (Hidden by default) -->
                        <div id="amount-success" class="mt-3 hidden">
                            <p class="text-[9px] font-black text-emerald-500 px-4 py-2 bg-emerald-50 rounded-full inline-flex items-center gap-2">
                                <i class="fa-solid fa-check-circle"></i>
                                <span>Amaun sah untuk diproses</span>
                            </p>
                        </div>
                    </div>

                    <button type="submit" id="submit-btn" class="w-full py-6 bg-indigo-600 text-white rounded-[30px] font-black text-sm hover:bg-black transition-all shadow-xl shadow-indigo-100 flex items-center justify-center gap-4 active:scale-95 group">
                        BAYAR SEKARANG
                        <i class="fa-solid fa-chevron-right text-[10px] transition-transform group-hover:translate-x-1"></i>
                    </button>
                </form>
                @else
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-slate-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fa-solid fa-exclamation-triangle text-3xl text-slate-300"></i>
                    </div>
                    <p class="text-sm font-black text-slate-400 uppercase tracking-widest">Tiada maklumat pelajar dijumpai</p>
                    <a href="{{ route('dashboard') }}" class="mt-4 inline-block text-xs font-black text-indigo-600 hover:underline uppercase">Kembali ke Dashboard</a>
                </div>
                @endif
            </div>

            <!-- INFO CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-12">
                <div class="bg-blue-50 p-6 rounded-3xl border border-blue-100">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                        <i class="fa-solid fa-shield-halved text-xl"></i>
                    </div>
                    <h4 class="text-xs font-black text-slate-800 uppercase mb-2">Selamat & Terjamin</h4>
                    <p class="text-[10px] text-slate-500 leading-relaxed">Transaksi dilindungi dengan teknologi enkripsi terkini</p>
                </div>
                
                <div class="bg-emerald-50 p-6 rounded-3xl border border-emerald-100">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center mb-4">
                        <i class="fa-solid fa-bolt text-xl"></i>
                    </div>
                    <h4 class="text-xs font-black text-slate-800 uppercase mb-2">Pantas & Mudah</h4>
                    <p class="text-[10px] text-slate-500 leading-relaxed">Pembayaran diproses dalam masa beberapa minit sahaja</p>
                </div>
                
                <div class="bg-purple-50 p-6 rounded-3xl border border-purple-100">
                    <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center mb-4">
                        <i class="fa-solid fa-receipt text-xl"></i>
                    </div>
                    <h4 class="text-xs font-black text-slate-800 uppercase mb-2">Bayar Separuh Dahulu</h4>
                    <p class="text-[10px] text-slate-500 leading-relaxed">Anda boleh bayar minimum 50% untuk yuran bulanan</p>
                </div>
            </div>

        </div>
    </div>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { 
            -webkit-appearance: none; margin: 0; 
        }
    </style>
    
    <script>
        // Setiap anak mungkin kelas lain, jadi bayaran minimum pun lain
        function tukarAnak() {
            const pilihan = document.getElementById('anak-select').selectedOptions[0];
            const minimum = parseFloat(pilihan.dataset.minimum);

            document.getElementById('minimum-payment').value = minimum;
            document.getElementById('minimum-papar').textContent = 'RM ' + minimum.toFixed(2);
            document.getElementById('min-amount-display').textContent = minimum.toFixed(2);
            toggleMonthSelect();
        }

        function toggleMonthSelect() {
            const type = document.getElementById('payment-type').value;
            const container = document.getElementById('month-select-container');
            const minimumNotice = document.getElementById('minimum-notice');
            const amountInput = document.getElementById('amount-input');
            
            if (type === 'monthly') {
                container.style.display = 'block';
                minimumNotice.style.display = 'block';
                // Set minimum for monthly
                const minPayment = document.getElementById('minimum-payment').value;
                amountInput.setAttribute('min', minPayment);
            } else {
                container.style.display = 'none';
                minimumNotice.style.display = 'none';
                // Remove minimum for non-monthly
                amountInput.removeAttribute('min');
                // Hide messages
                document.getElementById('amount-error').classList.add('hidden');
                document.getElementById('amount-success').classList.add('hidden');
            }
            validateAmount();
        }

        function validateAmount() {
            const type = document.getElementById('payment-type').value;
            const amountInput = document.getElementById('amount-input');
            const amount = parseFloat(amountInput.value) || 0;
            const minimumPayment = parseFloat(document.getElementById('minimum-payment').value);
            
            const errorDiv = document.getElementById('amount-error');
            const successDiv = document.getElementById('amount-success');
            const submitBtn = document.getElementById('submit-btn');
            
            // Only validate minimum for monthly payments
            if (type === 'monthly' && amount > 0) {
                if (amount < minimumPayment) {
                    // Show error
                    errorDiv.classList.remove('hidden');
                    successDiv.classList.add('hidden');
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    amountInput.classList.add('text-red-500');
                    return false;
                } else {
                    // Show success
                    errorDiv.classList.add('hidden');
                    successDiv.classList.remove('hidden');
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    amountInput.classList.remove('text-red-500');
                    return true;
                }
            } else {
                // For non-monthly or no amount entered yet
                errorDiv.classList.add('hidden');
                successDiv.classList.add('hidden');
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                amountInput.classList.remove('text-red-500');
                return true;
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleMonthSelect();
            
            const amountInput = document.getElementById('amount-input');
            amountInput.addEventListener('input', validateAmount);
            
            // Validate when type changes
            document.getElementById('payment-type').addEventListener('change', toggleMonthSelect);
        });

        // Validate before form submission
        document.getElementById('payment-form').addEventListener('submit', function(e) {
            const type = document.getElementById('payment-type').value;
            const amount = parseFloat(document.getElementById('amount-input').value) || 0;
            const minimumPayment = parseFloat(document.getElementById('minimum-payment').value);
            
            if (type === 'monthly' && amount < minimumPayment) {
                e.preventDefault();
                alert('Amaun minimum untuk bayaran bulanan adalah RM ' + minimumPayment.toFixed(2));
                document.getElementById('amount-input').focus();
                return false;
            }
        });
    </script>
</x-app-layout>