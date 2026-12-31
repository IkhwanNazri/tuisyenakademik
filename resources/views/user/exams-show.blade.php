<x-app-layout>
    <div class="py-6 bg-slate-50 min-h-screen font-sans">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- HEADER -->
            <div class="flex items-center gap-4 py-2">
                <a href="{{ route('user.exams') }}" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-slate-400 shadow-sm border border-slate-100 hover:text-indigo-600 transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <p class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em] mb-1">{{ $exam->subjek }}</p>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">{{ $exam->judul }}</h2>
                </div>
            </div>

            <!-- EXAM INFO CARD -->
            <div class="bg-white p-8 rounded-[40px] shadow-sm border border-slate-100 space-y-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="p-4 bg-slate-50 rounded-[24px]">
                        <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Durasi</p>
                        <p class="text-sm font-black text-slate-900">{{ $exam->durasi_menit }} Minit</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-[24px]">
                        <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Soalan</p>
                        <p class="text-sm font-black text-slate-900">{{ count($questions) }} Item</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-[24px]">
                        <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Tingkatan</p>
                        <p class="text-sm font-black text-slate-900">{{ $exam->tingkatan }}</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-[24px]">
                        <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Markah Lulus</p>
                        <p class="text-sm font-black text-emerald-600">{{ $exam->passing_grade }}%</p>
                    </div>
                </div>

                <div class="prose prose-slate max-w-none">
                    <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">Arahan Ujian</h4>
                    <p class="text-sm text-slate-600 font-medium">{{ $exam->deskripsi }}</p>
                </div>

                <div class="pt-6 border-t border-slate-50">
                    <button class="w-full py-5 bg-indigo-600 text-white rounded-[30px] font-black text-sm uppercase tracking-[0.2em] shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all active:scale-95">
                        MULA JAWAB SEKARANG
                    </button>
                    <p class="text-[10px] text-center text-slate-400 font-bold mt-4 uppercase tracking-tighter italic">Pastikan talian internet anda stabil sebelum bermula</p>
                </div>
            </div>
        </div>
    </div>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</x-app-layout>
