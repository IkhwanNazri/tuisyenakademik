<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Manual</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen p-4">

    <div class="max-w-md w-full bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100">
        <div class="bg-gradient-to-r from-green-600 to-green-500 p-6 text-center">
            <h2 class="text-white text-xs uppercase tracking-[0.2em] font-extrabold opacity-80">Langkah Terakhir</h2>
            <h1 class="text-2xl font-black text-white">Sahkan Bayaran</h1>
        </div>

        <div class="p-8">
            <div class="flex justify-between items-end mb-8 bg-gray-50 p-4 rounded-2xl">
                <div>
                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Kelas</p>
                    <p class="font-bold text-gray-700">{{ $transaction->kelas }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Jumlah</p>
                    <p class="text-2xl font-black text-blue-600">RM{{ number_format($transaction->jumlah, 2) }}</p>
                </div>
            </div>
            
            <div class="relative group mb-8">
                <div class="absolute -inset-1 bg-gradient-to-r from-green-400 to-blue-500 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-1000"></div>
                <div class="relative bg-white border-2 border-dashed border-gray-200 rounded-2xl p-6">
                    <p class="text-center text-[10px] font-bold text-gray-400 uppercase mb-4 tracking-widest">Imbas QR DuitNow</p>
                    
                    <div class="flex flex-col items-center justify-center">
                        <img id="qrImage" src="{{ asset('images/qr-pay') }}" 
                            alt="Scan QR" 
                            class="w-52 h-52 object-contain hover:scale-105 transition-transform duration-300">
                        
                        <button onclick="downloadQR()" class="mt-4 flex items-center gap-2 text-xs font-bold text-blue-600 bg-blue-50 px-4 py-2 rounded-full hover:bg-blue-100 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            SIMPAN KE GALERI
                        </button>
                    </div>

                    <div class="mt-6 text-center">
                        <p class="text-[10px] text-gray-400 uppercase font-bold">Rujukan Bank (Wajib):</p>
                        <div class="flex items-center justify-center gap-2">
                <span id="billCode" class="text-2xl font-mono font-black text-red-600 tracking-tighter">
                    {{ $transaction->bill_code }}
                </span>
        <button onclick="copyToClipboard()" class="p-1 hover:bg-red-200 rounded transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6a2 2 0 002-2V7a2 2 0 00-2-2h-6a2 2 0 00-2 2z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h6a2 2 0 012 2m-7 10H7a2 2 0 01-2-2V9a2 2 0 012-2h2" />
            </svg>
        </button>
    </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('payment.upload', $transaction->bill_code) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block mb-2 text-xs font-bold text-gray-500 uppercase tracking-wider">Muat Naik Resit</label>
                    <div class="relative">
                        <input type="file" name="resit" id="resit" class="hidden" required onchange="updateFileName()">
                        <label for="resit" class="flex items-center justify-center w-full border-2 border-gray-200 border-dashed py-4 rounded-xl cursor-pointer hover:bg-gray-50 transition">
                            <span id="file-name" class="text-sm text-gray-400">Pilih fail resit (JPG/PNG)...</span>
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-bold py-4 rounded-2xl transition duration-300 shadow-xl flex items-center justify-center gap-3">
                    <span>HANTAR SEKARANG</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </form>
            
            <p class="text-center text-[10px] text-gray-400 mt-6 leading-relaxed">
                Akaun akan diproses secara manual. Sila pastikan rujukan <strong>{{ $transaction->bill_code }}</strong> ditulis pada transaksi bank anda.
            </p>
        </div>
    </div>

    <script>
        function copyToClipboard() {
            const text = document.getElementById('billCode').innerText;
            navigator.clipboard.writeText(text).then(() => {
                alert('Rujukan disalin! Sila tampal di bahagian ');
            });
        }
        function updateFileName() {
            const input = document.getElementById('resit');
            const label = document.getElementById('file-name');
            label.textContent = input.files[0] ? input.files[0].name : "Pilih fail resit...";
            label.classList.remove('text-gray-400');
            label.classList.add('text-green-600', 'font-bold');
        }
        function downloadQR() {
    const qrImage = document.getElementById('qrImage');
    const imageUrl = qrImage.src;
    
    // Create temporary link
    const link = document.createElement('a');
    link.href = imageUrl;
    link.download = 'QR_Tuisyen_Akademik.png'; // Nama fail bila disave
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
    </script>
    
</body>
</html>