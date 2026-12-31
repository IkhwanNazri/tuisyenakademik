<x-app-layout>
    <div class="py-6 bg-slate-50 min-h-screen font-sans">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- HEADER -->
            <div class="flex items-center gap-4 py-2">
                <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-slate-400 shadow-sm border border-slate-100 hover:text-indigo-600 transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <p class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em] mb-1">Pusat Pembelajaran</p>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Latihan & Peperiksaan</h2>
                </div>
            </div>

            <!-- EXAM LIST -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-20">
                @forelse($exams as $exam)
                <div class="bg-white p-6 rounded-[40px] shadow-sm border border-slate-100 hover:border-indigo-100 transition-all flex flex-col justify-between group relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </div>
                            <span class="text-[9px] font-black bg-indigo-600 text-white px-3 py-1 rounded-full uppercase tracking-widest">{{ $exam->tingkatan }}</span>
                        </div>
                        
                        <h3 class="text-xl font-black text-slate-900 mb-2 leading-tight uppercase">{{ $exam->judul }}</h3>
                        <p class="text-xs text-slate-500 font-medium mb-6 line-clamp-2">{{ $exam->deskripsi }}</p>
                        
                        <div class="flex items-center gap-4 text-slate-400 mb-8">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-clock text-indigo-400"></i>
                                <span class="text-[10px] font-bold">{{ $exam->durasi_menit }} MINIT</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-book text-emerald-400"></i>
                                <span class="text-[10px] font-bold uppercase">{{ $exam->subjek }}</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('user.exams.show', $exam->id) }}" class="relative z-10 w-full py-4 bg-slate-900 text-white rounded-[24px] font-black text-xs uppercase tracking-widest text-center hover:bg-indigo-600 transition-colors shadow-lg">
                        Mula Ujian
                    </a>

                    <!-- Decor -->
                    <div class="absolute -right-4 -top-4 opacity-[0.03] group-hover:scale-110 transition-transform duration-700">
                        <i class="fa-solid fa-brain text-[150px]"></i>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-20 text-center space-y-4">
                    <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto text-slate-300 text-3xl">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <p class="text-slate-400 font-black uppercase text-xs tracking-[0.2em]">Tiada ujian aktif buat masa ini</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</x-app-layout>
