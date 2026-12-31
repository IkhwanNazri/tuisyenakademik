<!doctype html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
<!--<script src="https://cdn.tailwindcss.com"></script>-->

<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    /* Custom Swiper Bullet Style to match your theme */
    .swiper-pagination-bullet-active {
        background: #6366f1 !important;
        width: 20px !important;
        border-radius: 5px !important;
    }
</style>
  </head>
  <body class="font-[Plus Jakarta Sans]">
      
      
      <!--noti update-->
  @if(!session('seen_update_' . Auth::id())) 
    <div id="announcementModal" class="fixed inset-0 z-[100] flex items-center justify-center px-4 hidden">
        ...
    </div>

    @php 
        // Simpan session unik mengikut ID User
        session(['seen_update_' . Auth::id() => true]); 
    @endphp
@endif
      
      
      
      
    <!--  <div id="announcementModal" class="fixed inset-0 z-[100] flex items-center justify-center px-4 hidden">-->
    <!--<div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300 opacity-0" id="modalBackdrop"></div>-->
    
    <!--<div class="bg-white relative z-10 rounded-[35px] w-full max-w-sm p-6 shadow-2xl transform scale-90 opacity-0 transition-all duration-300" id="modalContent">-->
        
        <!--<div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-t-[35px] opacity-10"></div>-->

      

        <!--<div class="text-center space-y-3 relative">-->
        <!--    <h3 class="text-2xl font-black text-red-500 tracking-tight">Latest Update!</h3>-->
        <!--    <div class="space-y-2">-->
        <!--        <div class=" p-1  flex items-start gap-1 text-left">-->
        <!--            <i class="fa-solid fa-check-circle text-emerald-500 mt-1"></i>-->
        <!--            <p class="text-xs font-bold text-slate-600">Tambah Pembelian Modul dan Buku.</p>-->
        <!--        </div>-->
        <!--        <div class="p-1  flex items-start gap-1 text-left">-->
        <!--            <i class="fa-solid fa-check-circle text-emerald-500 mt-1"></i>-->
        <!--            <p class="text-xs font-bold text-slate-600">Icon Baru</p>-->
        <!--        </div>-->
                
        <!--    </div>-->
        <!--</div>-->

        <!--<button onclick="closeAnnouncement()" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-3.5 rounded-2xl mt-6 shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transition-all active:scale-95">-->
        <!--    Faham, Terima Kasih!-->
        <!--</button>-->
<!--        <button onclick="closeAnnouncement()" -->
<!--    class="absolute -bottom-16 left-1/2 right transform-translate-x-1/2 w-12 h-12 bg-white/10 hover:bg-white/20 border border-white/20 text-white rounded-full flex items-center justify-center backdrop-blur-md transition-all active:scale-90 shadow-lg group">-->
<!--    <i class="fa-solid fa-xmark text-xl group-hover:rotate-90 transition-transform duration-300"></i>-->
<!--</button>-->
<!--<div class="absolute -bottom-20 left-0 w-full flex justify-center">-->
<!--    <button onclick="closeAnnouncement()" -->
<!--        class="w-12 h-12 bg-white/20 border border-white/30 text-white rounded-full flex items-center justify-center backdrop-blur-md hover:bg-white/30 transition-all active:scale-90 shadow-xl">-->
<!--        <i class="fa-solid fa-xmark text-xl"></i>-->
<!--    </button>-->
<!--</div>-->
<!--    </div>-->
<!--</div>-->
      
      
      
      
      
      
   <x-app-layout>
  
    <div class="py-6 bg-slate-50 min-h-screen ">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- HEADER APP STYLE -->
            <div class="flex items-center justify-between py-2">
                <div>
                    <p class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em] mb-1">Portal Pelajar</p>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Hai, {{ explode(' ', Auth::user()->name)[0] }}!</h2>
                </div>
                <div class="flex items-center gap-3">
                    <div class=" mx-auto px-2 sm:px-4 bg-white rounded-2xl flex items-center justify-center text-slate-400 shadow-sm border border-slate-100">
                       <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 bg-slate-50 border border-transparent text-sm leading-4 font-black rounded-xl text-slate-600 hover:text-indigo-600 focus:outline-none transition ease-in-out duration-150">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-user-circle text-lg"></i>
                                <span class="hidden md:inline">{{ Auth::user()->name }}</span>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-2xl text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none transition duration-150 ease-in-out">
                    <i class="fa-solid fa-circle-user text-2xl"></i>
                </button>
            </div>
            
                    </div>
                </div>
            </div>

            <!-- WALLET CARD (Grab/TnG Style) -->
            <div class="bg-gradient-to-br from-indigo-700 via-indigo-600 to-indigo-800 rounded-[40px] p-8 shadow-2xl shadow-indigo-200 relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="font-extrabold text-lg text-white uppercase   mb-2">Total Bayaran Berjaya</p>
                    <div class="flex items-baseline gap-2 mb-8">
                        <span class="text-white text-xl font-black">RM</span>
                        <h3 class="text-5xl font-black text-white tracking-tighter">
                            {{ number_format($totalPaid, 0) }}<span class="text-lg  ">.{{ explode('.', number_format($totalPaid, 2))[1] }}</span>
                        </h3>
                    </div>
                    
                    <div class="flex gap-3">
                        <div class="flex-1 py-3 px-4 bg-white/10 backdrop-blur-md rounded-2xl border border-white/10 flex items-center gap-3">
                            <div class="w-8 h-8 bg-emerald-400/20 text-emerald-400 rounded-lg flex items-center justify-center text-sm">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div>
                                <p class="text-[8px] font-black text-indigo-100 uppercase mb-0.5 opacity-60 tracking-widest">Status</p>
                                <p class="text-[10px] font-black text-white uppercase tracking-widest">AKTIF</p>
                            </div>
                        </div>
                        <div class="flex-1 py-3 px-4 bg-white/10 backdrop-blur-md rounded-2xl border border-white/10 flex items-center gap-3">
                            <div class="w-8 h-8 bg-amber-400/20 text-amber-400 rounded-lg flex items-center justify-center text-sm">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </div>
                            <div>
                                <p class="text-[8px] font-black text-indigo-100 uppercase mb-0.5 opacity-60 tracking-widest">Sesi</p>
                                <p class="text-[10px] font-black text-white uppercase tracking-widest">2026</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Decor -->
                <div class="absolute top-[-20px] right-[-20px] opacity-10 group-hover:scale-110 transition-transform duration-700">
                    <i class="fa-solid fa-wallet text-[200px] rotate-12"></i>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="grid grid-cols-4 gap-4 py-2 mb-8">
                <a href="{{ route('bayaran.page') }}" class="flex flex-col items-center gap-2 cursor-pointer group">
                    <div class="w-16 h-16  flex items-center justify-center  group-hover: group-hover:text-white transition-all duration-300">
                        <x-icons.card-custom name="card" class="w-15 h-15" />
                    </div>
                    <span class="text-[12px] font-bold text-slate-600 uppercase tracking-tighter">Bayar</span>
                </a>
                
                <a href="{{ route('pelajar.qr', $student->id ?? 0) }}" target="_blank" class="flex flex-col items-center gap-2 group">
                    <div class="w-16 h-16  flex items-center justify-center text-2xl  group-hover: group-hover:text-white transition-all duration-300">
                        <x-icons.card-custom name="qr" class="w-10 h-10" />
                    </div>
                    <span class="text-[12px] font-black text-slate-600 uppercase tracking-tighter">Kad Scan</span>
                </a>
                
                <a href="{{ route('user.exams') }}" class="flex flex-col items-center gap-2 group">
                    <div class="w-16 h-16  rounded-[24px] flex items-center justify-center text-2xl  group-hover: group-hover:text-white transition-all duration-300">
                     <x-icons.card-custom name="book" class="w-10 h-10" />
                    </div>
                    <span class="text-[12px] font-black text-slate-600 uppercase tracking-tighter">Ujian</span>
                </a>
                
                <a href="{{ route('user.transactions') }}" class="flex flex-col items-center gap-2 group">
                    <div class="w-16 h-16 ] flex items-center justify-center text-2xl group-hover: group-hover:text-white transition-all duration-300">
                        <x-icons.card-custom name="history" class="w-10 h-10" />
                    </div>
                    <span class="text-[12px] font-black text-slate-600 uppercase tracking-tighter">Sejarah</span>
                </a>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-[25px] flex items-center gap-4 animate-bounce-short">
                    <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center"><i class="fa-solid fa-check"></i></div>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif





            <!--jaualan-->
         <section id="modul" class="space-y-5">
               <div class="flex items-center justify-between px-2">
                    <h4 class="text-sm font-black text-slate-800 uppercase tracking-widest">Modul & Buku</h4>
                    <span class="text-[10px] font-black text-red-600 uppercase tracking-widest opacity-60">Promosi Terkini</span>
                </div>
                
                
                <div class="swiper mySwiper rounded-3xl overflow-hidden shadow-lg border border-white">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="{{ asset('images/gambar.jfif') }}" class="w-full  object-cover" alt="Banner 1">
                        </div>
                        <div class="swiper-slide">
                            <img src="{{ asset('images/gambar.jfif') }}" class="w-full  object-cover" alt="Banner 2">
                        </div>
                        <div class="swiper-slide">
                            <img src="{{ asset('images/gambar.jfif') }}" class="w-full  object-cover" alt="Banner 3">
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </section>
            
            
            
            

            <!-- ACTIVITY FEED & CALENDAR (2 Columns) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 pb-20">
                 <!-- Calendar Column -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-sm font-black text-slate-800 uppercase tracking-widest">Jadual</h4>
                        <span class="text-[9px] font-black text-indigo-600 uppercase tracking-widest opacity-60">Sesi 2026</span>
                    </div>
                    <div class="bg-white p-2 rounded-[40px] shadow-sm border border-slate-100">
                        <div id="calendar" class="text-xs font-bold"></div>
                    </div>
                </div>







                <!-- Transactions Column -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between px-2">
                        <h4 class="text-sm font-black text-slate-800 uppercase tracking-widest">Aktiviti Terkini</h4>
                        <a href="{{ route('user.transactions') }}" class="text-[9px] font-black text-indigo-600 uppercase tracking-widest opacity-60 hover:opacity-100">Lihat Semua</a>
                    </div>

                    <div class="space-y-3">
                        @forelse(Auth::user()->transactions()->latest()->take(5)->get() as $trx)
                        <div class="bg-white p-5 rounded-[30px] flex items-center justify-between shadow-sm border border-slate-50 hover:border-indigo-100 transition-all group">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-xl shadow-inner group-hover:scale-110 transition-transform
                                    @if($trx->status == 'success') bg-emerald-50 text-emerald-500 @else bg-amber-50 text-amber-500 @endif">
                                    @if($trx->type == 'monthly')
                                        <i class="fa-solid fa-calendar-check"></i>
                                    @else
                                        <i class="fa-solid fa-tags"></i>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-xs font-black text-slate-800 uppercase leading-none mb-1">
                                        {{ $trx->type == 'monthly' ? 'Yuran '.$trx->bulan : ($trx->type == 'registration' ? 'Pendaftaran' : ucfirst($trx->type)) }}
                                    </p>
                                    <p class="text-[9px] font-bold text-slate-400 tracking-tighter">{{ $trx->created_at->format('d M Y, h:i A') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="text-right">
                                    <p class="text-sm font-black text-slate-800 tracking-tight">RM{{ number_format($trx->jumlah, 2) }}</p>
                                    @if($trx->status == 'success')
                                        <a href="{{ route('transaction.pdf', $trx->id) }}" target="_blank" class="text-[9px] font-black text-indigo-500 uppercase flex items-center justify-end gap-1 mt-1 hover:underline">
                                            <i class="fa-solid fa-file-pdf"></i> Resit
                                        </a>
                                    @else
                                        <span class="text-[9px] font-black text-amber-500 uppercase mt-1 block tracking-widest">{{ $trx->status }}</span>
                                    @endif
                                </div>
                                @if($trx->status == 'pending' || $trx->status == 'failed')
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('toyyibpay.bayar', ['bill_code' => $trx->bill_code]) }}" class="w-10 h-10 bg-indigo-600 text-white rounded-xl flex items-center justify-center shadow-lg shadow-indigo-100 group-hover:translate-x-1 transition-transform animate-pulse">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                    <form action="{{ route('transaction.destroy', $trx->id) }}" method="POST" onsubmit="return confirm('Batal transaksi ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-10 h-10 bg-rose-50 text-rose-500 rounded-xl flex items-center justify-center hover:bg-rose-500 hover:text-white transition-all">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="py-12 text-center text-slate-300 font-black uppercase text-[10px] tracking-widest italic opacity-40">Tiada rekod bayaran dikesan</div>
                        @endforelse
                    </div>
                </div>

               
            </div>
        </div>
        <nav x-data="{ open: false }" class="bg-white border-b border-gray-100">

<div class="fixed bottom-8 left-1/2 -translate-x-1/2 w-auto z-[9999] md:hidden ">
    <div class="bg-[#212020] rounded-[45px] border border-white/5 py-3 px-8 flex justify-center items-center gap-8 relative overflow-hidden">
        
        <a href="#kelas" onclick="setActive(this)" class="nav-item flex flex-col items-center gap-1.5 group relative z-10 transition-all active:scale-90">
            <div class="icon-box w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 bg-[#EBFF54]">
                <i class="fas fa-graduation-cap text-xl text-[#212020]"></i>
            </div>
            <span class="text-[9px] font-black text-white uppercase tracking-widest">Kelas</span>
        </a>

  <a href="javascript:void(0)" onclick="toggleJadualModal()" class="nav-item flex flex-col items-center gap-1.5 group relative z-10 transition-all active:scale-90">
    <div class="icon-box w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300">
        <i class="fas fa-calendar-alt text-xl text-white"></i>
    </div>
    <span class="text-[9px] font-black text-white uppercase tracking-widest">Jadual</span>
</a>

        <a href="{{ route('login') }}" onclick="setActive(this)" class="nav-item flex flex-col items-center gap-1.5 group relative z-10 transition-all active:scale-90">
            <div class="icon-box w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300">
                <i class="fas fa-user text-xl text-white"></i>
            </div>
            <span class="text-[9px] font-black text-white uppercase tracking-widest">Log In</span>
        </a>

    </div>
</div>
</nav>
    </div>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js' defer></script>
    <style>
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { 
            -webkit-appearance: none; margin: 0; 
        }
        @keyframes bounce-short {
            0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
            40% {transform: translateY(-5px);}
        }
        .animate-bounce-short {
            animation: bounce-short 1s ease-in-out infinite;
        }
        /* Custom FullCalendar Style - Premium Look */
        .fc { 
            font-family: 'Plus Jakarta Sans', sans-serif !important; 
            border: none !important;
        }
        .fc-header-toolbar { 
            margin-bottom: 24px !important; 
            padding: 0 4px;
        }
        .fc-toolbar-title { 
            font-size: 1.1rem !important; 
            font-weight: 900 !important; 
            text-transform: uppercase; 
            letter-spacing: -0.02em;
            color: #1e1b4b; 
        }
        .fc-button { 
            background: #ffffff !important; 
            border: 1px solid #f1f5f9 !important; 
            color: #64748b !important; 
            font-size: 0.75rem !important; 
            font-weight: 800 !important; 
            border-radius: 14px !important; 
            text-transform: uppercase !important;
            padding: 8px 16px !important;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05) !important;
            transition: all 0.2s ease !important;
        }
        .fc-button:hover {
            background: #f8fafc !important;
            color: #4f46e5 !important;
            border-color: #e2e8f0 !important;
        }
        .fc-button-active { 
            background: #6366f1 !important; 
            color: white !important; 
            border-color: #6366f1 !important;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3) !important;
        }
        
        /* Grid styling */
        .fc-theme-standard td, .fc-theme-standard th {
            border: 1px solid #f8fafc !important;
        }
        .fc-col-header-cell { 
            background: transparent !important; 
            padding: 12px 0 !important; 
            font-size: 0.65rem !important; 
            text-transform: uppercase; 
            font-weight: 900; 
            color: #94a3b8;
            letter-spacing: 0.1em;
        }
        .fc-daygrid-day {
            transition: all 0.2s ease;
        }
        .fc-daygrid-day:hover {
            background: #f1f5f9/30 !important;
        }
        .fc-daygrid-day-number {
            font-weight: 800 !important;
            padding: 8px !important;
            font-size: 0.8rem !important;
            color: #64748b;
        }
        .fc-day-today {
            background: #f5f3ff !important;
        }
        .fc-day-today .fc-daygrid-day-number {
            color: #6366f1 !important;
            background: #ffffff !important;
            border-radius: 10px !important;
            margin: 4px !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05) !important;
        }
        
        /* Event styling */
        .fc-event {
            border-radius: 8px !important;
            padding: 2px 6px !important;
            border: none !important;
            font-size: 0.65rem !important;
            font-weight: 800 !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05) !important;
            margin-bottom: 2px !important;
        }
        .fc-daygrid-event-dot {
            border-width: 4px !important;
        }
    </style>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev',
                    center: 'title',
                    right: 'next'
                },
                height: 'auto',
                events: @json($events),
                eventClick: function(info) {
                    alert('Event: ' + info.event.title + '\nDescription: ' + (info.event.extendedProps.description || 'Tiada deskripsi'));
                }
            });
            calendar.render();
        });
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    // Guna window.onload atau check jika Swiper wujud untuk elak error "Swiper is not defined"
    window.addEventListener('load', function() {
        if (typeof Swiper !== 'undefined') {
            new Swiper(".mySwiper", {
                loop: true,
                spaceBetween: 10,
                autoplay: {
                    delay: 2500,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
            });
        }
    });
    // Logic untuk Announcement Modal
// document.addEventListener('DOMContentLoaded', function() {
//     const modal = document.getElementById('announcementModal');
//     const backdrop = document.getElementById('modalBackdrop');
//     const content = document.getElementById('modalContent');

//     // Jika modal wujud dalam HTML (lepas tapis dek Blade), terus tunjuk
//     if (modal) {
//         setTimeout(() => {
//             modal.classList.remove('hidden');
//             requestAnimationFrame(() => {
//                 backdrop.classList.remove('opacity-0');
//                 content.classList.remove('scale-90', 'opacity-0');
//                 content.classList.add('scale-100', 'opacity-100');
//             });
//         }, 800);
//     }
// });

// function closeAnnouncement() {
//     const modal = document.getElementById('announcementModal');
//     const backdrop = document.getElementById('modalBackdrop');
//     const content = document.getElementById('modalContent');

//     backdrop.classList.add('opacity-0');
//     content.classList.remove('scale-100', 'opacity-100');
//     content.classList.add('scale-90', 'opacity-0');

//     setTimeout(() => {
//         modal.classList.add('hidden');
//     }, 300);
// }
</script>

</x-app-layout>
  </body>
</html>


