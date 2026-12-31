<x-app-layout>
    <div class="py-6 bg-slate-50 min-h-screen font-sans">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- HEADER -->
            <div class="flex items-center gap-4 py-2">
                <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-slate-400 shadow-sm border border-slate-100 hover:text-indigo-600 transition-colors">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <p class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em] mb-1">Rekod Pembayaran</p>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Sejarah Transaksi</h2>
                </div>
            </div>

            <!-- TRANSACTION LIST -->
            <div class="space-y-4 pb-20">
                @forelse($transactions as $trx)
                <div class="bg-white p-5 rounded-[30px] flex items-center justify-between shadow-sm border border-slate-50 hover:border-indigo-100 transition-all group">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-xl shadow-inner group-hover:scale-110 transition-transform
                            @if($trx->status == 'success' || $trx->status == 'berjaya') bg-emerald-50 text-emerald-500 @else bg-amber-50 text-amber-500 @endif">
                            @if($trx->type == 'monthly')
                                <i class="fa-solid fa-calendar-check"></i>
                            @elseif($trx->type == 'registration')
                                <i class="fa-solid fa-user-plus"></i>
                            @else
                                <i class="fa-solid fa-receipt"></i>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs font-black text-slate-800 uppercase leading-none mb-1">
                                {{ $trx->type == 'monthly' ? 'Yuran '.$trx->bulan : ($trx->type == 'registration' ? 'Pendaftaran' : ucfirst($trx->type)) }}
                            </p>
                            <p class="text-[9px] font-bold text-slate-400 tracking-tighter">{{ $trx->created_at->format('d M Y, h:i A') }}</p>
                            <p class="text-[9px] font-black text-indigo-400 mt-1">{{ $trx->kelas }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-xl font-black text-slate-800 tracking-tight">RM{{ number_format($trx->jumlah, 2) }}</p>
                            @if($trx->status == 'success' || $trx->status == 'berjaya')
                                <div class="flex items-center justify-end gap-2 mt-1">
                                    <span class="text-[9px] font-black text-emerald-500 uppercase tracking-widest">Berjaya</span>
                                    <a href="{{ route('transaction.pdf', $trx->id) }}" target="_blank" class="text-[9px] font-black text-indigo-500 uppercase flex items-center gap-1 hover:underline">
                                        <i class="fa-solid fa-file-pdf"></i> Resit
                                    </a>
                                </div>
                            @elseif($trx->status == 'pending')
                                <span class="text-[9px] font-black text-amber-500 uppercase mt-1 block tracking-widest animate-pulse">Menunggu Bayaran</span>
                            @else
                                <span class="text-[9px] font-black text-rose-500 uppercase mt-1 block tracking-widest">{{ $trx->status }}</span>
                            @endif
                        </div>
                        @if($trx->status == 'pending')
                        <a href="{{ route('toyyibpay.bayar', ['bill_code' => $trx->bill_code]) }}" class="w-10 h-10 bg-indigo-600 text-white rounded-xl flex items-center justify-center shadow-lg shadow-indigo-100 hover:translate-x-1 transition-transform">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        @endif
                    </div>
                </div>
                @empty
                <div class="py-20 text-center space-y-4">
                    <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto text-slate-300 text-3xl">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <p class="text-slate-400 font-black uppercase text-xs tracking-[0.2em]">Tiada rekod transaksi dijumpai</p>
                </div>
                @endforelse

                <!-- PAGINATION -->
                <div class="pt-4">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .pagination { display: flex; justify-content: center; gap: 0.5rem; }
        .pagination li { list-style: none; }
        .pagination li a, .pagination li span { 
            padding: 0.5rem 1rem; 
            border-radius: 12px; 
            background: white; 
            font-size: 0.75rem; 
            font-weight: 900; 
            color: #64748b;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .pagination li.active span { background: #4f46e5; color: white; }
    </style>
</x-app-layout>
