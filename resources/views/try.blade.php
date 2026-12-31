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
    </style>
</head>
<body class="pb-20">

<div class="bg-indigo-900 text-white p-8 pb-24 rounded-b-[50px] shadow-lg">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-4">
                <button id="back-link" onclick="prevStep()" class="hidden bg-white/20 hover:bg-white/30 backdrop-blur-md w-10 h-10 rounded-xl flex items-center justify-center transition-all border border-white/30 shadow-sm active:scale-90">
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
        
        <div class="step active" id="step-1">
            <div class="max-w-md mx-auto mb-8 space-y-3">
                <label class="text-[11px] font-black text-white md:text-gray-400 uppercase tracking-widest ml-2 block">Pilih Status</label>
                
                <label class="block cursor-pointer">
                    <input type="radio" name="status" value="baru" class="hidden card-radio" checked>
                    <div class="card-content flex items-center p-4 bg-white rounded-3xl border-2 border-transparent shadow-sm transition-all">
                        <div class="w-12 h-12 bg-sky-100 rounded-2xl flex items-center justify-center text-sky-600 mr-4">
                            <i class="fa-solid fa-user-plus text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800">Pelajar Baru</h3>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">Bayaran Online (Toyyibpay)</p>
                        </div>
                    </div>
                </label>

                <label class="block cursor-pointer">
                    <input type="radio" name="status" value="lama" class="hidden card-radio">
                    <div class="card-content flex items-center p-4 bg-white rounded-3xl border-2 border-transparent shadow-sm transition-all">
                        <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600 mr-4">
                            <i class="fa-solid fa-users text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800">Pelajar Lama</h3>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">Bayaran Manual (QR/Cash)</p>
                        </div>
                    </div>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 ">
                @php
                    $kelasList = [
                        ['id' => 1, 'nama' => 'Membaca', 'harga' => 180, 'hari' => 'Sabtu', 'jam' => '8.30am - 10.30am', 'bg' => 'bg-amber-500', 'pendaftaran' => 30, 'modul' => 70, 'yuran' => 80],
                        ['id' => 2, 'nama' => 'Tahun 1 & 2', 'harga' => 200, 'hari' => 'Ahad', 'jam' => '8.30am - 10.30am', 'bg' => 'bg-sky-500', 'pendaftaran' => 30, 'modul' => 70, 'yuran' => 100],
                        ['id' => 3, 'nama' => 'Tahun 3 & 4', 'harga' => 230, 'hari' => 'Isnin & Selasa', 'jam' => '8.00pm - 10.00pm', 'bg' => 'bg-blue-600', 'pendaftaran' => 30, 'modul' => 100, 'yuran' => 100],
                        ['id' => 4, 'nama' => 'Tahun 5 & 6', 'harga' => 250, 'hari' => 'Rabu & Khamis', 'jam' => '8.00pm - 10.00pm', 'bg' => 'bg-indigo-600', 'pendaftaran' => 30, 'modul' => 100, 'yuran' => 120],
                        ['id' => 5, 'nama' => 'UPKK', 'harga' => 150, 'hari' => 'Jumaat', 'jam' => '3.00pm - 5.00pm', 'bg' => 'bg-emerald-600', 'pendaftaran' => 30, 'modul' => 40, 'yuran' => 80],
                        ['id' => 6, 'nama' => 'Tahfiz Qiraat', 'harga' => 300, 'hari' => 'Harian', 'jam' => '6.00pm - 7.00pm', 'bg' => 'bg-rose-600', 'pendaftaran' => 50, 'modul' => 100, 'yuran' => 150],
                    ];
                @endphp

                @foreach($kelasList as $k)
                <label class="cursor-pointer group">
                    <input type="radio" name="kelas" value="{{ $k['nama'] }}" class="hidden card-radio" onchange="selectKelas('{{ $k['nama'] }}', {{ $k['harga'] }})">
                    <div class="card-content relative bg-white border-2 border-transparent rounded-[35px] shadow-md p-6 transition-all duration-300 h-full flex flex-col">
                        
                        <div class="check-badge absolute top-5 right-5 hidden w-7 h-7 bg-sky-600 text-white rounded-full items-center justify-center shadow-lg border-2 border-white z-10">
                            <i class="fa-solid fa-check text-xs"></i>
                        </div>

                        <div class="flex items-center gap-4 mb-5">
                            <div class="{{ $k['bg'] }} text-white w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg transform group-hover:rotate-6 transition-transform">
                                <i class="fa-solid fa-book-open text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-gray-800 leading-tight">{{ $k['nama'] }}</h3>
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sesi 2026</span>
                            </div>
                        </div>

                        <div class="space-y-2 mb-6 flex-1">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500 font-semibold">Pendaftaran</span>
                                <span class="text-gray-800 font-bold text-xs">RM{{ $k['pendaftaran'] }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500 font-semibold">Buku & Modul</span>
                                <span class="text-gray-800 font-bold text-xs">RM{{ $k['modul'] }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500 font-semibold">Yuran Bulanan</span>
                                <span class="text-gray-800 font-bold text-xs">RM{{ $k['yuran'] }}</span>
                            </div>
                            <div class="pt-3 border-t border-dashed border-gray-100 flex justify-between items-center">
                                <span class="text-sky-600 font-black text-xs uppercase italic">Jadual Masa</span>
                                <div class="text-right">
                                    <p class="text-[11px] font-bold text-gray-700">{{ $k['hari'] }}</p>
                                    <p class="text-[10px] font-medium text-gray-400">{{ $k['jam'] }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 -mx-6 -mb-6 p-4 mt-auto flex justify-between items-center rounded-b-[35px] border-t border-gray-50 group-hover:bg-sky-50 transition-colors">
                            <span class="text-xs font-black text-gray-400 uppercase tracking-widest ml-2">Total Bayaran</span>
                            <span class="price-tag text-2xl font-black text-gray-800 transition-colors">RM{{ $k['harga'] }}</span>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- step 2222 -->
            <div class="step hidden" id="step-2">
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
                        <input type="text" name="nama_pelajar" placeholder="CONTOH: MUHAMMAD ALI BIN AHMAD" 
                            class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-sky-500 focus:ring-0 shadow-sm font-bold text-gray-700 placeholder:text-gray-300 transition-all uppercase">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">No. MyKid / IC</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fa-solid fa-fingerprint text-sky-500 text-sm"></i>
                        </div>
                        <input type="number" name="ic_pelajar" placeholder="CONTOH: 150102101234" 
                            class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-sky-500 focus:ring-0 shadow-sm font-bold text-gray-700 placeholder:text-gray-300 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">Umur (2026)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fa-solid fa-cake-candles text-sky-500 text-sm"></i>
                            </div>
                            <select name="umur_pelajar" class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-sky-500 focus:ring-0 shadow-sm font-bold text-gray-700 appearance-none transition-all">
                                <option value="">Pilih</option>
                                <option value="5">5 TAHUN</option>
                                <option value="6">6 TAHUN</option>
                                <option value="7">7 TAHUN</option>
                                <option value="8">8 TAHUN</option>
                                <option value="9">9 TAHUN</option>
                                <option value="10">10 TAHUN</option>
                                <option value="11">11 TAHUN</option>
                                <option value="12">12 TAHUN</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">Jantina</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fa-solid fa-venus-mars text-sky-500 text-sm"></i>
                            </div>
                            <select name="jantina_pelajar" class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-sky-500 focus:ring-0 shadow-sm font-bold text-gray-700 appearance-none transition-all">
                                <option value="">Pilih</option>
                                <option value="L">LELAKI</option>
                                <option value="P">PEREMPUAN</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        

        <!-- step 33 -->
         <div class="step hidden" id="step-3">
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
                <input type="text" name="nama_penjaga" placeholder="NAMA PENUH" 
                    class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-emerald-500 focus:ring-0 shadow-sm font-bold text-gray-700 placeholder:text-gray-300 transition-all uppercase">
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">No. Telefon (WhatsApp)</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-phone text-emerald-500 text-sm"></i>
                </div>
                <input type="tel" name="no_tel" placeholder="CONTOH: 0123456789" 
                    class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-emerald-500 focus:ring-0 shadow-sm font-bold text-gray-700 placeholder:text-gray-300 transition-all">
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="text-[11px] font-black text-gray-400 uppercase tracking-widest ml-2">Alamat Kediaman</label>
            <div class="relative">
                <div class="absolute inset-top-0 left-0 pl-4 pt-4 flex items-start pointer-events-none">
                    <i class="fa-solid fa-location-dot text-emerald-500 text-sm"></i>
                </div>
                <textarea name="alamat" rows="3" placeholder="ALAMAT LENGKAP" 
                    class="block w-full pl-11 pr-4 py-4 bg-white border-2 border-transparent rounded-2xl focus:border-emerald-500 focus:ring-0 shadow-sm font-bold text-gray-700 placeholder:text-gray-300 transition-all uppercase"></textarea>
            </div>
        </div>

    </div>
</div>
    
</div>

    </div>
</div>

        <div class="max-w-4xl mx-auto px-4 -mt-16 sticky-spacer">
    
    <div class="fixed bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-white via-white to-transparent z-50">
        <div class="max-w-md mx-auto">
            <input type="hidden" id="final_price">
            <input type="hidden" id="final_class">

            <button onclick="nextStep()" class="w-full bg-indigo-900 text-white font-black py-5 rounded-3xl shadow-2xl shadow-indigo-950 active:scale-95 transition-all flex items-center justify-center gap-3 border-b-4 border-indigo-950">
                <span>TERUSKAN PENDAFTARAN</span>
                <i class="fa-solid fa-arrow-right text-sm"></i>
            </button>
        </div>
    </div>
</div>
    </div>

    <script>
        function selectKelas(nama, harga) {
            document.getElementById('final_price').value = harga;
            document.getElementById('final_class').value = nama;
            console.log("Selected:", nama, "RM", harga);
        }
        // Simpan state step sekarang
let currentStep = 1;

function selectKelas(nama, harga) {
    document.getElementById('final_price').value = harga;
    document.getElementById('final_class').value = nama;
}

function updateUI() {
    const bars = document.querySelectorAll('#progress-bars div');
    const backBtn = document.getElementById('back-link');
    const btnText = document.getElementById('btn-text');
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

    // Tunjuk/Sorok butang Back kat atas
    currentStep > 1 ? backBtn.classList.remove('hidden') : backBtn.classList.add('hidden');

    // Update Teks
    if (currentStep === 1) {
        stepLabel.innerText = "Langkah 1 / 3";
        mainTitle.innerText = "Pilih Kelas 2026";
        btnText.innerText = "TERUSKAN";
    } else if (currentStep === 2) {
        stepLabel.innerText = "Langkah 2 / 3";
        mainTitle.innerText = "MAKLUMAT PELAJAR";
        btnText.innerText = "TERUSKAN";
    } else if (currentStep === 3) {
        stepLabel.innerText = "Langkah 3 / 3";
        mainTitle.innerText = "MAKLUMAT PENJAGA";
        btnText.innerText = "HANTAR PENDAFTARAN";
    }
    window.scrollTo(0, 0);
}

function nextStep() {
    if (currentStep === 1) {
        if (!document.getElementById('final_class').value) {
            Swal.fire({ icon: 'warning', title: 'Pilih Kelas', text: 'Sila pilih satu kelas dahulu!', confirmButtonColor: '#0284c7' });
            return;
        }
        document.getElementById('step-1').classList.add('hidden');
        document.getElementById('step-2').classList.remove('hidden');
        currentStep = 2;
    } 
    else if (currentStep === 2) {
        const nama = document.getElementsByName('nama_pelajar')[0].value;
        if (!nama) {
            Swal.fire({ icon: 'error', title: 'Nama Kosong', text: 'Sila isi nama penuh pelajar.', confirmButtonColor: '#0284c7' });
            return;
        }
        document.getElementById('step-2').classList.add('hidden');
        document.getElementById('step-3').classList.remove('hidden');
        currentStep = 3;
    } 
    else if (currentStep === 3) {
        const penjaga = document.getElementsByName('nama_penjaga')[0].value;
        if (!penjaga) {
            Swal.fire({ icon: 'error', title: 'Maklumat Penjaga', text: 'Sila lengkapkan nama penjaga.', confirmButtonColor: '#0284c7' });
            return;
        }
        Swal.fire({ icon: 'success', title: 'Berjaya!', text: 'Pendaftaran anda sedang dihantar...', showConfirmButton: false, timer: 2000 });
    }
    updateUI();
}

function prevStep() {
    // Logic UNTUK BACK - Langsung takde semakan (Validation)
    // Supaya user boleh patah balik sesuka hati
    if (currentStep === 2) {
        document.getElementById('step-2').classList.add('hidden');
        document.getElementById('step-1').classList.remove('hidden');
        currentStep = 1;
    } else if (currentStep === 3) {
        document.getElementById('step-3').classList.add('hidden');
        document.getElementById('step-2').classList.remove('hidden');
        currentStep = 2;
    }
    updateUI(); // Update tajuk & progress bar balik ke asal
}
// Pastikan butang sticky tu ada function ni
// document.querySelector('button[onclick]').setAttribute('onclick', 'nextStep()');

// // Pasang function ni kat butang sticky tu
// document.querySelector('button').onclick = nextStep;
    </script>
</body>
</html>