<!DOCTYPE html>
<html lang="ms">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-01.png') }}">
    <meta name="google-site-verification" content="91QjRmcCyKwsj1Vywvpa1Tzf5xbytaH2WVSJHnoewSo" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/luminous-lightbox/2.3.2/luminous-basic.min.css" media="print" onload="this.media='all'">

<link rel="apple-touch-icon" href="{{ asset('images/logo-01.png') }}">
<link rel="shortcut icon" href="{{ asset('images/logo-01.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <title>{{ config('app.name', 'Pusat Tuisyen Akademik Terbilang') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap"
        rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" media="print" onload="this.media='all'">
    <style>
        /* Modern font display swap for all fonts */
        @font-face { font-family: 'Plus Jakarta Sans'; font-display: swap; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
  
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        indigoCustom: '#4f46e5',
                    }
                }
            }
        }
    </script>

    <style>
     html, body {
        max-width: 100%;
        overflow-x: clip;
        /*position: relative;*/
        -webkit-text-size-adjust: 100%;
        margin: 0;
        padding: 0;
        /* Buat Safari lebih responsif pada touch */
       -webkit-overflow-scrolling: touch;
        scroll-behavior: auto !important; /* Biar JS yang handle smooth scroll */
    }

/* Tambah ini supaya bila skrol, tajuk tak sorok bawah navbar atas */
section {
        overflow: hidden; 
        width: 100%;
        position: relative;
    }
        body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f8fafc;
        transition: background-color 0.5s ease;
    }

        .bg-grid {
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 30px 30px;
        }

        .dark .bg-grid {
            background-image: radial-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px);
        }

        /* Smooth Floating Animation */
        .float {
            animation: floating 3s infinite ease-in-out;
        }

        @keyframes floating {
            0% {
                transform: translateY(0px) rotate(2deg);
            }

            50% {
                transform: translateY(-15px) rotate(4deg);
            }

            100% {
                transform: translateY(0px) rotate(2deg);
            }
        }

  .glow-blob {
        position: absolute;
        width: 500px;
        height: 500px;
        filter: blur(80px);
        z-index: -1;
        opacity: 0.4;
        transition: all 1s ease;
        pointer-events: none; /* Supaya tak boleh di-skrol */
    }
    section[id] {
        scroll-margin-top: 100px;
    }
        /* Kad asas */
        /* Card Setup */
        /* --- BENTO CARD SECTION (UPDATED) --- */
        .bento-card {
            background: white;
            border-radius: 2rem;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            /* Penting: Supaya info yang slide up tak nampak masa awal */
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            min-height: 350px;
            /* Pastikan tinggi kad sekata */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .dark .bento-card {
            background: #1e293b;
            border-color: rgba(255, 255, 255, 0.1);
        }

        #kelas .bento-card {
            position: relative;
            overflow: hidden;
            background: #1a1b3a;
            /* Deep Navy/Purple base */
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Efek Glow/Bubble Blur */
        .bubble {
            position: absolute;
            border-radius: 50%;
            filter: blur(50px);
            z-index: 1;
            opacity: 0.4;
        }

        .bubble-1 {
            width: 150px;
            height: 150px;
            background: #6366f1;
            top: -20px;
            right: -20px;
        }

        .bubble-2 {
            width: 100px;
            height: 100px;
            background: #a855f7;
            bottom: 20%;
            left: -10%;
        }

        /* Glassmorphism untuk Jadual & Pricing */
        .glass-pill {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .white-pill {
            background: #ffffff;
            color: #1a1b3a;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        }

        .inner-schedule {
            background: rgba(255, 255, 255, 0.95);
            color: #1a1b3a;
        }

        /* Responsive: Untuk Mobile (Touch), bagi dia nampak sikit info tu asal-asal */
        @media (max-width: 768px) {
            .bento-card:hover {
                transform: translateY(-5px);
            }

            .info-detail {
                max-height: 200px;
                opacity: 1;
            }
            body {
        padding-bottom: 100px; /* Beri ruang supaya content tak kena tutup dengan navbar */
    }
        }



        /* Custom Scrollbar */
       /* Custom Scrollbar untuk Desktop */
  ::-webkit-scrollbar {
        width: 0px;
        background: transparent;
    }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #4f46e5;
            border-radius: 10px;
        }
        [data-aos] {
    pointer-events: none;
}
.aos-animate {
    pointer-events: auto;
}

@keyframes pulse-whatsapp {
        0% { transform: scale(1); shadow: 0 0 0 0 rgba(37, 211, 102, 0.7); }
        70% { transform: scale(1.05); shadow: 0 0 0 15px rgba(37, 211, 102, 0); }
        100% { transform: scale(1); shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
    }
    .whatsapp-btn {
        animation: pulse-whatsapp 2s infinite;
    }
    </style>
</head>

<body class="bg-grid">

    {{-- Dipotong di sini supaya hiasan tidak melebarkan skrin telefon --}}
    <div class="absolute inset-0 -z-10 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="glow-blob bg-indigo-400 top-[-100px] left-[-100px] animate-pulse"></div>
        <div class="glow-blob bg-pink-400 bottom-[-100px] right-[-100px] opacity-20"></div>
    </div>

    <header class="fixed top-0 w-full z-50 px-4 py-4 md:px-6 md:py-6">
        <nav
            class="max-w-7xl mx-auto bg-white/40 backdrop-blur-2xl border border-white/40 shadow-lg rounded-3xl md:rounded-[2.5rem] px-4 md:px-8 py-3 md:py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <!-- <div
                    class="bg-indigo-600 w-8 h-8 md:w-10 md:h-10 rounded-xl flex items-center justify-center rotate-3 shadow-lg shadow-indigo-500/50">
                    <i class="fas fa-graduation-cap text-white text-sm md:text-lg"></i>
                </div> -->

                <span><img src="{{ asset('images/logo-01.png') }}" alt="Logo"
                        class="w-10 h-10" width="40" height="40"></span>
                <span
                    class="font-extrabold text-sm md:text-xl tracking-tighter text-purple-900 uppercase ">Pusat
                    Tuisyen Akademik Terbilang<span class="text-indigo-600">.</span></span>
            </div>

            <div class="flex items-center gap-2 md:gap-6">
                <button onclick="toggleTheme()"
                    class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 hover:rotate-12 transition-all">
                    <i class="fas fa-moon"></i>
                    <i class="fas fa-sun hidden"></i>
                </button>
                <a href="{{ route('login') }}"
                    class="hidden sm:block text-xs font-bold text-gray-600 hover:text-indigo-600 transition">Log
                    In</a>
                <a href="{{ route('login') }}"
                    class="bg-indigo-600 text-white px-5 md:px-8 py-2 md:py-3 rounded-xl text-[10px] md:text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-500/30 transition-all active:scale-95">Daftar</a>
            </div>
        </nav>
    </header>

    <section class="relative pt-32 md:pt-44 pb-20 px-6">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-10 md:gap-16 items-center">
            <div>
                <div
                    class="inline-flex items-center gap-2 bg-indigo-50 border border-indigo-100 px-4 py-2 rounded-full mb-8">
                    <span class="w-2 h-2 rounded-full bg-indigo-600 animate-ping"></span>
                    <a href="https://www.google.com/maps/search/?api=1&query=Pusat+Tuisyen+Akademik+Terbilang+Tanjong+Karang" 
   target="_blank" 
   class="inline-flex items-center gap-2 px-6 py-2 bg-white border border-indigo-100 rounded-full shadow-sm hover:shadow-md hover:scale-105 transition-all cursor-pointer">
    
    <span class="w-2 h-2 bg-indigo-600 rounded-full"></span>
    
    <span class="text-[10px] font-black text-indigo-600 uppercase tracking-[0.2em]">
        Kami Disini !
    </span>

    <i class="fas fa-location-dot text-indigo-600 text-xs ml-2"></i>
</a>
                </div>
                <h1
                    class="text-4xl md:text-7xl font-extrabold text-gray-900 leading-[1.1] mb-8 tracking-tighter">
                    Belajar Lebih <span
                        class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-fuchsia-500">Pintar</span>,
                    Bukan Lebih Keras.
                </h1>
                <p
                    class="text-gray-500 text-base md:text-lg mb-10 max-w-lg leading-relaxed font-medium">
                    Sertai komuniti pelajar cemerlang kami. Dapatkan bimbingan eksklusif dengan teknik pembelajaran abad
                    ke-21.
                </p>
                <div class="flex flex-wrap gap-4">
                  
                  
                    <a href="{{ route('login') }}" 
       class="bg-amber-400 text-gray-900 px-8 py-4 rounded-2xl font-bold hover:shadow-2xl transition-all hover:-translate-y-1">
       Log In
    </a>
                    <a href="#kelas" 
       class="bg-white border border-gray-200 px-8 py-4 rounded-2xl font-bold hover:bg-gray-50 transition-all flex items-center gap-2">
       <i class="fa-solid fa-graduation-cap"></i> Lihat Kelas
    </a>
                </div>
            </div>

            <div class="relative">
                <div class="relative rounded-[2.5rem] md:rounded-[4rem] overflow-hidden shadow-2xl float">
                    <img src="{{ asset('images/hero-optimized.webp') }}" class="w-full h-[350px] md:h-[500px] object-cover" alt="Student" fetchpriority="high" style="content-visibility: auto;" width="800" height="500">
                </div>
                <div
                    class="absolute -bottom-5 md:-bottom-10 -left-5 md:-left-10 bg-white p-4 md:p-6 rounded-[1.5rem] md:rounded-[2rem] shadow-2xl border border-gray-50 flex items-center gap-3 md:gap-5 -rotate-3 hover:rotate-0 transition-transform cursor-default">
                    <div class="flex -space-x-3">
                        <img loading="lazy" src="https://i.pravatar.cc/100?u=1"
                            class="w-8 h-8 md:w-12 md:h-12 rounded-full border-4 border-white">
                        <img loading="lazy" src="https://i.pravatar.cc/100?u=2"
                            class="w-8 h-8 md:w-12 md:h-12 rounded-full border-4 border-white">
                        <img loading="lazy" src="https://i.pravatar.cc/100?u=3"
                            class="w-8 h-8 md:w-12 md:h-12 rounded-full border-4 border-white">
                    </div>
                    <div>
                        <p class="text-[10px] md:text-sm font-black text-gray-900">200+ Pelajar</p>
                        <p
                            class="text-[8px] md:text-[10px] text-gray-400 font-bold uppercase tracking-widest leading-none">
                            Berjaya 2025</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- <section class="py-24 px-6 overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-black text-gray-900 mb-16 text-center italic"
                data-aos="fade-up">Program <span class="text-indigo-600">Terbaik</span></h2>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <div class="md:col-span-8 bento-card md:bg-blue-600 border-2 border-blue-600 rounded-[2.5rem] md:rounded-[3rem] overflow-hidden group min-h-[350px] flex flex-col md:flex-row items-center"
                    data-aos="fade-right">
                    <div class="p-8 md:p-12 md:w-1/2">
                        <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-widest mb-4 block">Pakej
                            Popular</span>
                        <h3 class="text-2xl md:text-4xl font-black text-gray-900 mb-4 leading-tight">SPM
                            Mega Booster</h3>
                        <p class="text-gray-500 mb-6 font-medium text-sm md:text-base">Teknik
                            menjawab soalan ramalan dengan bimbingan pemeriksa kertas SPM.</p>
                        <button
                            class="bg-indigo-600 text-white px-6 md:px-8 py-3 rounded-xl font-bold text-xs md:text-sm hover:scale-105 transition-all">Lihat
                            Detail</button>
                    </div>
                    <div class="md:w-1/2 h-64 md:h-full w-full overflow-hidden">
                        <img loading="lazy" src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&q=80&w=800"
                            class="w-full h-full object-cover img-zoom">
                    </div>
                </div>

                <div class="md:col-span-4 bento-card border-2 border-blue-600 rounded-[2.5rem] md:rounded-[3rem] overflow-hidden group"
                    data-aos="fade-left">
                    <div class="h-48 md:h-56 overflow-hidden">
                        <img loading="lazy" src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&q=80&w=600"
                            class="w-full h-full object-cover img-zoom">
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl md:text-2xl font-black text-gray-900 mb-2">Primary School
                        </h3>
                        <p class="text-gray-500 text-xs md:text-sm font-medium">Asas Kukuh & Seronok
                            untuk Tahun 1-6.</p>
                    </div>
                </div>

                <div class="md:col-span-4 bento-card border-2 border-blue-600 rounded-[2.5rem] md:rounded-[3rem] overflow-hidden group"
                    data-aos="fade-up" data-aos-delay="100">
                    <div class="h-48 md:h-56 overflow-hidden">
                        <img loading="lazy" src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80&w=600"
                            class="w-full h-full object-cover img-zoom">
                    </div>
                    <div class="p-8">
                        <h3 class="text-xl md:text-2xl font-black text-gray-900 mb-2">Secondary Low</h3>
                        <p class="text-gray-500 text-xs md:text-sm font-medium">UASA & PT3 Mastery
                            bimbingan pakar.</p>
                    </div>
                </div>

                <div class="md:col-span-8 bento-card rounded-[2.5rem] md:rounded-[3rem] p-8 md:p-12 flex items-center justify-between bg-gradient-to-r from-indigo-600 to-fuchsia-600 text-white relative overflow-hidden"
                    data-aos="fade-up" data-aos-delay="200">
                    <div class="max-w-md relative z-10">
                        <h3 class="text-2xl md:text-4xl font-black mb-4 italic">Tiada Lagi Masalah Matematik!</h3>
                        <p class="text-indigo-100 opacity-90 text-sm md:text-base">Modul visualisasi 3D kami membantu
                            pelajar faham konsep dalam masa 30 minit.</p>
                    </div>
                    <i
                        class="fas fa-shapes text-8xl md:text-[10rem] absolute right-[-10px] bottom-[-20px] opacity-20 hidden md:block rotate-12"></i>
                </div>
            </div>
        </div>
    </section> -->

    <section class="py-20 px-4 md:px-10 bg-[#f8fafc]" id="kelas">
        <div class="max-w-7xl mx-auto">

            <div class="mb-16">
                <h1
                    class="text-5xl md:text-7xl font-black text-slate-900 tracking-tighter leading-tight uppercase">
                    <span class="text-red-600">[</span>
                    Kelas & Yuran<span class="text-red-600">]</span>
                </h1>
                <p class="text-slate-500 font-bold mt-4 flex items-center gap-3">
                    <span class="w-8 h-1 bg-red-600"></span> Pengambilan Sesi Mac 2026
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                <div
                    class="group relative w-full min-h-[450px] duration-500 overflow-hidden rounded-[2.5rem] bg-neutral-900 text-neutral-50 p-8 md:p-10 flex flex-col justify-between shadow-2xl">
                    <div
                        class="absolute blur-[50px] duration-500 group-hover:blur-none w-72 h-72 rounded-full group-hover:translate-x-12 group-hover:translate-y-12 bg-sky-900/50 right-1 -bottom-24">
                    </div>
                    <div
                        class="absolute blur-[40px] duration-500 group-hover:blur-none w-12 h-12 rounded-full group-hover:translate-x-12 group-hover:translate-y-2 bg-indigo-700 right-12 bottom-12">
                    </div>
                    <div
                        class="absolute blur-[60px] duration-500 group-hover:blur-none w-36 h-36 rounded-full group-hover:translate-x-12 group-hover:-translate-y-12 bg-indigo-800 right-1 -top-12">
                    </div>
                    <div
                        class="absolute blur-[50px] duration-500 group-hover:blur-none w-24 h-24 bg-sky-700/50 rounded-full group-hover:-translate-x-12 top-10 left-10">
                    </div>

                    <div class="z-10 flex flex-col justify-between h-full">
                        <div>
                            <span
                                class="bg-red-600 text-white text-[10px] font-black px-4 py-2 rounded-full uppercase tracking-widest">Terhad</span>
                            <h2 class="text-4xl md:text-5xl font-black text-white mt-6 tracking-tight">Kelas Membaca
                            </h2>
                            <p class="text-neutral-300 text-sm mt-4 max-w-sm">Bahasa Melayu
                            </p>
                        </div>

                        <div class="mt-8 flex flex-col gap-6">
                            <div class="flex flex-wrap gap-3">
                                <div class="bg-white px-4 py-4 rounded-2xl text-neutral-900 flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Bulanan</span>
                                    <span class="text-2xl font-bold">RM80</span>
                                </div>
                                <div
                                    class="bg-white/10 backdrop-blur-md border border-white/20 px-6 py-4 rounded-2xl text-white flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Daftar</span>
                                    <span class="text-2xl font-bold">RM30</span>
                                </div>
                                <div
                                    class="bg-white/10 backdrop-blur-md border border-white/20 px-6 py-4 rounded-2xl text-white flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Buku & Modul</span>
                                    <span class="text-2xl font-bold">RM70</span>
                                </div>
                            </div>

                            <div class="bg-white/90 backdrop-blur-lg rounded-3xl p-6 text-neutral-900 border-l-8 border-amber-400">
                                <div class="flex justify-between items-start">
                                <p class="text-[10px] font-black uppercase text-neutral-400 mb-2">Jadual Kelas</p>
                                <span
                                    class="bg-amber-400 text-neutral-900 text-[10px] font-black px-4 py-2 rounded-full uppercase">2 Jam Seminggu</span>
                            </div>
                                
                                
                                <div class="flex justify-between items-end">
                                    <div>
                                        <p class="text-lg font-black uppercase leading-none">Sabtu</p>
                                        <p class="text-sm font-bold text-indigo-600">8.30 AM - 10.30 AM</p>
                                    </div>
                                    <a href="{{ route('login') }}"
                                            class="bg-neutral-900 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-indigo-600 transition-colors">Daftar</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="group relative w-full min-h-[450px] duration-500 overflow-hidden rounded-[2.5rem] bg-neutral-900 text-neutral-50 p-8 md:p-10 flex flex-col justify-between shadow-2xl">
                    <div
                        class="absolute blur-[50px] duration-500 group-hover:blur-none w-72 h-72 rounded-full group-hover:translate-x-12 group-hover:translate-y-12 bg-emerald-900/50 right-1 -bottom-24">
                    </div>
                    <div
                        class="absolute blur-[40px] duration-500 group-hover:blur-none w-12 h-12 rounded-full group-hover:translate-x-12 group-hover:translate-y-2 bg-teal-700 right-12 bottom-12">
                    </div>
                    <div
                        class="absolute blur-[60px] duration-500 group-hover:blur-none w-36 h-36 rounded-full group-hover:translate-x-12 group-hover:-translate-y-12 bg-emerald-800 right-1 -top-12">
                    </div>
                    <div
                        class="absolute blur-[50px] duration-500 group-hover:blur-none w-24 h-24 bg-teal-700/50 rounded-full group-hover:-translate-x-12 top-10 left-10">
                    </div>

                    <div class="z-10 flex flex-col justify-between h-full">
                        <div>
                            <div class="flex justify-between items-start">
                                <span
                                    class="bg-red-600 text-white text-[10px] font-black px-4 py-2 rounded-full uppercase tracking-widest">Terhad</span>
                                
                            </div>
                            <h2 class="text-4xl md:text-5xl font-black text-white mt-6 tracking-tight">Tahun 3 & 4</h2>
                            <p class="text-neutral-300 text-sm mt-4 max-w-sm">Bahasa Melayu, Bahasa Inggeris, Matematik & Sains 
                               </p>
                        </div>

                        <div class="mt-8 flex flex-col gap-6">
                            <div class="flex flex-wrap gap-3">
                                <div class="bg-white px-4 py-4 rounded-2xl text-neutral-900 flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Bulanan</span>
                                    <span class="text-2xl font-bold">RM100</span>
                                </div>
                                <div
                                    class="bg-white/10 backdrop-blur-md border border-white/20 px-6 py-4 rounded-2xl text-white flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Daftar</span>
                                    <span class="text-2xl font-bold">RM30</span>
                                </div>
                                <div
                                    class="bg-white/10 backdrop-blur-md border border-white/20 px-6 py-4 rounded-2xl text-white flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Buku & Modul</span>
                                    <span class="text-2xl font-bold">RM100</span>
                                </div>
                            </div>

                            <div class="bg-white/90 backdrop-blur-lg rounded-3xl p-6 text-neutral-900 border-l-8 border-amber-400">
                                <div class="flex justify-between items-start">
                                <p class="text-[10px] font-black uppercase text-neutral-400 mb-2">Jadual Kelas</p>
                                <span
                                    class="bg-amber-400 text-neutral-900 text-[10px] font-black px-2 py-2 rounded-full uppercase">4 Jam Seminggu</span>
                            </div>
                                
                                
                                <div class="flex justify-between items-end">
                                    <div>
                                        <p class="text-lg font-black uppercase leading-none">Isnin & Selasa</p>
                                        <p class="text-sm font-bold text-indigo-600">8.00 PM - 10.00 PM</p>
                                    </div>
                                   <a href="{{ route('login') }}"
                                            class="bg-neutral-900 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-indigo-600 transition-colors">Daftar</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                  <div
                    class="group relative w-full min-h-[450px] duration-500 overflow-hidden rounded-[2.5rem] bg-neutral-900 text-neutral-50 p-8 md:p-10 flex flex-col justify-between shadow-2xl">
                    <div
                        class="absolute blur-[50px] duration-500 group-hover:blur-none w-72 h-72 rounded-full group-hover:translate-x-12 group-hover:translate-y-12 bg-sky-900/50 right-1 -bottom-24">
                    </div>
                    <div
                        class="absolute blur-[40px] duration-500 group-hover:blur-none w-12 h-12 rounded-full group-hover:translate-x-12 group-hover:translate-y-2 bg-indigo-700 right-12 bottom-12">
                    </div>
                    <div
                        class="absolute blur-[60px] duration-500 group-hover:blur-none w-36 h-36 rounded-full group-hover:translate-x-12 group-hover:-translate-y-12 bg-indigo-800 right-1 -top-12">
                    </div>
                    <div
                        class="absolute blur-[50px] duration-500 group-hover:blur-none w-24 h-24 bg-sky-700/50 rounded-full group-hover:-translate-x-12 top-10 left-10">
                    </div>

                    <div class="z-10 flex flex-col justify-between h-full">
                        <div>
                            <span
                                class="bg-red-600 text-white text-[10px] font-black px-4 py-2 rounded-full uppercase tracking-widest">Terhad</span>
                            <h2 class="text-4xl md:text-5xl font-black text-white mt-6 tracking-tight">Tahun 5 & 6
                            </h2>
                            <p class="text-neutral-300 text-sm mt-4 max-w-sm">Bahasa Melayu, Bahasa Inggeris, Matematik & Sains 
                            </p>
                        </div>

                        <div class="mt-8 flex flex-col gap-6">
                            <div class="flex flex-wrap gap-3">
                                <div class="bg-white px-4 py-4 rounded-2xl text-neutral-900 flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Bulanan</span>
                                    <span class="text-2xl font-bold">RM120</span>
                                </div>
                                <div
                                    class="bg-white/10 backdrop-blur-md border border-white/20 px-6 py-4 rounded-2xl text-white flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Daftar</span>
                                    <span class="text-2xl font-bold">RM30</span>
                                </div>
                                <div
                                    class="bg-white/10 backdrop-blur-md border border-white/20 px-6 py-4 rounded-2xl text-white flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Buku & Modul</span>
                                    <span class="text-2xl font-bold">RM100</span>
                                </div>
                            </div>

                            <div class="bg-white/90 backdrop-blur-lg rounded-3xl p-6 text-neutral-900 border-l-8 border-amber-400">
                                <div class="flex justify-between items-start">
                                <p class="text-[10px] font-black uppercase text-neutral-400 mb-2">Jadual Kelas</p>
                                <span
                                    class="bg-amber-400 text-neutral-900 text-[10px] font-black px-4 py-2 mb-4 rounded-full uppercase">4 Jam Seminggu</span>
                            </div>
                                
                                
                                <div class="flex justify-between items-end">
                                    <div>
                                        <p class="text-lg font-black uppercase leading-none">Khamis & Jumaat</p>
                                        <p class="text-sm font-bold text-indigo-600">8.00 PM - 10.00 PM</p>
                                    </div>
                                    <a href="{{ route('login') }}"
                                            class="bg-neutral-900 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-indigo-600 transition-colors">Daftar</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                
                <div
                    class="group relative w-full min-h-[450px] duration-500 overflow-hidden rounded-[2.5rem] bg-neutral-900 text-neutral-50 p-8 md:p-10 flex flex-col justify-between shadow-2xl">
                    <div
                        class="absolute blur-[50px] duration-500 group-hover:blur-none w-72 h-72 rounded-full group-hover:translate-x-12 group-hover:translate-y-12 bg-emerald-900/50 right-1 -bottom-24">
                    </div>
                    <div
                        class="absolute blur-[40px] duration-500 group-hover:blur-none w-12 h-12 rounded-full group-hover:translate-x-12 group-hover:translate-y-2 bg-teal-700 right-12 bottom-12">
                    </div>
                    <div
                        class="absolute blur-[60px] duration-500 group-hover:blur-none w-36 h-36 rounded-full group-hover:translate-x-12 group-hover:-translate-y-12 bg-emerald-800 right-1 -top-12">
                    </div>
                    <div
                        class="absolute blur-[50px] duration-500 group-hover:blur-none w-24 h-24 bg-teal-700/50 rounded-full group-hover:-translate-x-12 top-10 left-10">
                    </div>

                    <div class="z-10 flex flex-col justify-between h-full">
                        <div>
                            <div class="flex justify-between items-start">
                                <span
                                    class="bg-red-600 text-white text-[10px] font-black px-4 py-2 rounded-full uppercase tracking-widest">Terhad</span>
                                
                            </div>
                            <h2 class="text-4xl md:text-5xl font-black text-white mt-6 tracking-tight">Tingkatan 1 </h2>
                            <p class="text-neutral-300 text-sm mt-4 max-w-sm">Bahasa Inggeris, Matematik </p>
                        </div>

                        <div class="mt-8 flex flex-col gap-6">
                            <div class="flex flex-wrap gap-3">
                                <div class="bg-white px-4 py-4 rounded-2xl text-neutral-900 flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Bulanan</span>
                                    <span class="text-2xl font-bold">RM80</span>
                                </div>
                                <div
                                    class="bg-white/10 backdrop-blur-md border border-white/20 px-6 py-4 rounded-2xl text-white flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Daftar</span>
                                    <span class="text-2xl font-bold">RM30</span>
                                </div>
                                <div
                                    class="bg-white/10 backdrop-blur-md border border-white/20 px-6 py-4 rounded-2xl text-white flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Buku & Modul</span>
                                    <span class="text-2xl font-bold">RM80</span>
                                </div>
                            </div>

                            <div class="bg-white/90 backdrop-blur-lg rounded-3xl p-6 text-neutral-900 border-l-8 border-amber-400">
                                <div class="flex justify-between items-start">
                                <p class="text-[10px] font-black uppercase text-neutral-400 mb-2">Jadual Kelas</p>
                                <span
                                    class="bg-amber-400 text-neutral-900 text-[10px] font-black px-2 py-2 rounded-full uppercase">2 Jam Seminggu</span>
                            </div>
                                
                                
                                <div class="flex justify-between items-end">
                                    <div>
                                        <p class="text-lg font-black uppercase leading-none">Sabtu</p>
                                        <p class="text-sm font-bold text-indigo-600">8.30 AM - 10.30 AM</p>
                                    </div>
                                   <a href="{{ route('login') }}"
                                            class="bg-neutral-900 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-indigo-600 transition-colors">Daftar</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                
                <div
                    class="group relative w-full min-h-[450px] duration-500 overflow-hidden rounded-[2.5rem] bg-neutral-900 text-neutral-50 p-8 md:p-10 flex flex-col justify-between shadow-2xl">
                    <div
                        class="absolute blur-[50px] duration-500 group-hover:blur-none w-72 h-72 rounded-full group-hover:translate-x-12 group-hover:translate-y-12 bg-emerald-900/50 right-1 -bottom-24">
                    </div>
                    <div
                        class="absolute blur-[40px] duration-500 group-hover:blur-none w-12 h-12 rounded-full group-hover:translate-x-12 group-hover:translate-y-2 bg-teal-700 right-12 bottom-12">
                    </div>
                    <div
                        class="absolute blur-[60px] duration-500 group-hover:blur-none w-36 h-36 rounded-full group-hover:translate-x-12 group-hover:-translate-y-12 bg-emerald-800 right-1 -top-12">
                    </div>
                    <div
                        class="absolute blur-[50px] duration-500 group-hover:blur-none w-24 h-24 bg-teal-700/50 rounded-full group-hover:-translate-x-12 top-10 left-10">
                    </div>

                    <div class="z-10 flex flex-col justify-between h-full">
                        <div>
                            <div class="flex justify-between items-start">
                                <span
                                    class="bg-red-600 text-white text-[10px] font-black px-4 py-2 rounded-full uppercase tracking-widest">Terhad</span>
                                
                            </div>
                            <h2 class="text-4xl md:text-5xl font-black text-white mt-6 tracking-tight">Tingkatan 2 & 3 </h2>
                            <p class="text-neutral-300 text-sm mt-4 max-w-sm">Bahasa Inggeris, Matematik</p>
                        </div>

                        <div class="mt-8 flex flex-col gap-6">
                            <div class="flex flex-wrap gap-3">
                                <div class="bg-white px-4 py-4 rounded-2xl text-neutral-900 flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Bulanan</span>
                                    <span class="text-2xl font-bold">RM80</span>
                                </div>
                                <div
                                    class="bg-white/10 backdrop-blur-md border border-white/20 px-6 py-4 rounded-2xl text-white flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Daftar</span>
                                    <span class="text-2xl font-bold">RM30</span>
                                </div>
                                <div
                                    class="bg-white/10 backdrop-blur-md border border-white/20 px-6 py-4 rounded-2xl text-white flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Buku & Modul</span>
                                    <span class="text-2xl font-bold">RM80</span>
                                </div>
                            </div>

                            <div class="bg-white/90 backdrop-blur-lg rounded-3xl p-6 text-neutral-900 border-l-8 border-amber-400">
                                <div class="flex justify-between items-start">
                                <p class="text-[10px] font-black uppercase text-neutral-400 mb-2">Jadual Kelas</p>
                                <span
                                    class="bg-amber-400 text-neutral-900 text-[10px] font-black px-2 py-2 rounded-full uppercase">4 Jam Seminggu</span>
                            </div>
                                
                                
                                <div class="flex justify-between items-end">
                                    <div>
                                        <p class="text-lg font-black uppercase leading-none">Sabtu</p>
                                        <p class="text-sm font-bold text-indigo-600">10.0 AM - 12.30 PM</p>
                                    </div>
                                    <a href="{{ route('login') }}"
                                            class="bg-neutral-900 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-indigo-600 transition-colors">Daftar</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div
                    class="group relative w-full min-h-[450px] duration-500 overflow-hidden rounded-[2.5rem] bg-neutral-900 text-neutral-50 p-8 md:p-10 flex flex-col justify-between shadow-2xl">
                    <div
                        class="absolute blur-[50px] duration-500 group-hover:blur-none w-72 h-72 rounded-full group-hover:translate-x-12 group-hover:translate-y-12 bg-emerald-900/50 right-1 -bottom-24">
                    </div>
                    <div
                        class="absolute blur-[40px] duration-500 group-hover:blur-none w-12 h-12 rounded-full group-hover:translate-x-12 group-hover:translate-y-2 bg-teal-700 right-12 bottom-12">
                    </div>
                    <div
                        class="absolute blur-[60px] duration-500 group-hover:blur-none w-36 h-36 rounded-full group-hover:translate-x-12 group-hover:-translate-y-12 bg-emerald-800 right-1 -top-12">
                    </div>
                    <div
                        class="absolute blur-[50px] duration-500 group-hover:blur-none w-24 h-24 bg-teal-700/50 rounded-full group-hover:-translate-x-12 top-10 left-10">
                    </div>

                    <div class="z-10 flex flex-col justify-between h-full">
                        <div>
                            <div class="flex justify-between items-start">
                                <span
                                    class="bg-red-600 text-white text-[10px] font-black px-4 py-2 rounded-full uppercase tracking-widest">Terhad</span>
                                
                            </div>
                            <h2 class="text-4xl md:text-5xl font-black text-white mt-6 tracking-tight">Tingkatan 4 & 5 </h2>
                            <p class="text-neutral-300 text-sm mt-4 max-w-sm">Bahasa Inggeris, Matematik</p>
                        </div>

                        <div class="mt-8 flex flex-col gap-6">
                            <div class="flex flex-wrap gap-3">
                                <div class="bg-white px-4 py-4 rounded-2xl text-neutral-900 flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Bulanan</span>
                                    <span class="text-2xl font-bold">RM100</span>
                                </div>
                                <div
                                    class="bg-white/10 backdrop-blur-md border border-white/20 px-6 py-4 rounded-2xl text-white flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Daftar</span>
                                    <span class="text-2xl font-bold">RM30</span>
                                </div>
                                <div
                                    class="bg-white/10 backdrop-blur-md border border-white/20 px-6 py-4 rounded-2xl text-white flex-1 min-w-[120px]">
                                    <span
                                        class="block text-[9px] font-black uppercase opacity-60 leading-none mb-1">Buku & Modul</span>
                                    <span class="text-2xl font-bold">RM100</span>
                                </div>
                            </div>

                            <div class="bg-white/90 backdrop-blur-lg rounded-3xl p-6 text-neutral-900 border-l-8 border-amber-400">
                                <div class="flex justify-between items-start">
                                <p class="text-[10px] font-black uppercase text-neutral-400 mb-2">Jadual Kelas</p>
                                <span
                                    class="bg-amber-400 text-neutral-900 text-[10px] font-black px-2 py-2 rounded-full uppercase">4 Jam Seminggu</span>
                            </div>
                                
                                
                                <div class="flex justify-between items-end">
                                    <div>
                                        <p class="text-lg font-black uppercase leading-none">Rabu & Sabtu</p>
                                        <p class="text-sm font-bold text-indigo-600">8.00 PM - 10.00 PM</p>
                                    </div>
                                    
                                         <a href="{{ route('login') }}"
                                            class="bg-neutral-900 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-indigo-600 transition-colors">Daftar</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

               

            </div>
        </div>
    </section>

    <footer class="py-20 text-center text-gray-400 font-bold text-[10px] md:text-xs uppercase tracking-[0.3em] px-6">
        © 2026 Pusat Tuisyen Terbilang. <br class="md:hidden"> Built for Excellence & Digital Native.
    </footer>
    
    
    <a href="https://wa.me/{{ config('pusat.telefon_admin') }}?text=Infotuisyen" target="_blank" 
   class="whatsapp-btn fixed bottom-28 md:bottom-10 right-6 z-[9999] bg-[#25D366] text-white w-14 h-14 md:w-16 md:h-16 rounded-full flex items-center justify-center shadow-2xl transition-all active:scale-90">
    <i class="fab fa-whatsapp text-3xl md:text-4xl"></i>
    <span class="pointer-events-none absolute right-full mr-3 bg-white text-slate-900 px-3 py-1 rounded-lg text-xs font-bold shadow-sm whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity hidden md:block">
        Tanya Kami!
    </span>
</a>
    
    <!--bottom nav-->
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
</div>

@include('components.bot-kelas')

<div id="modalJadual" class="fixed inset-0 z-[9999] hidden flex items-center justify-center bg-black/70 backdrop-blur-sm p-4">
    <div class="relative bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl transition-all transform scale-95" id="modalContent">
        
        <div class="flex justify-between items-center p-4 border-b">
            <h3 class="text-xs font-black uppercase tracking-widest text-indigo-600">Jadual Tuisyen 2026</h3>
            <button onclick="toggleJadualModal()" class="text-slate-400 hover:text-red-500 transition-colors">
                <i class="fas fa-times-circle text-xl"></i>
            </button>
        </div>

        <div class="p-2 bg-slate-100">
            <img loading="lazy" src="{{ asset('images/jadual') }}" alt="Jadual" class="w-full h-auto rounded-lg shadow-sm">
        </div>
    </div>
</div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 1000,
                once: true,
                easing: 'ease-out-cubic'
            });
        });

        // Toggle Theme Function
        function toggleTheme() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
        }

        // Check stored theme
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
        function setActive(element) {
    // Logic tukar warna icon (Sama macam sebelum ini)
    const items = document.querySelectorAll('.nav-item');
    items.forEach(item => {
        const iconBox = item.querySelector('.icon-box');
        const icon = item.querySelector('i');
        if (iconBox && icon) {
            iconBox.classList.remove('bg-[#EBFF54]');
            icon.classList.remove('text-[#212020]');
            icon.classList.add('text-white');
        }
    });

    const activeIconBox = element.querySelector('.icon-box');
    const activeIcon = element.querySelector('i');
    if (activeIconBox && activeIcon) {
        activeIconBox.classList.add('bg-[#EBFF54]');
        activeIcon.classList.add('text-[#212020]');
        activeIcon.classList.remove('text-white');
    }

    // FIX SAFARI: Smooth Scroll Manually
    const targetId = element.getAttribute('href');
    if (targetId && targetId.startsWith('#')) {
        event.preventDefault(); // Sangat penting untuk Safari
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            const offset = 120; // Ruang untuk navbar
            const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - offset;
            
            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        }
    }
}

function openJadual() {
    Swal.fire({
        title: 'JADUAL TUISYEN 2026',
        imageUrl: 'images/jadual.png',
        imageAlt: 'Jadual',
        showCloseButton: true,
        showConfirmButton: false,
        background: '#fff',
        customClass: {
            popup: 'rounded-3xl'
        }
    });
}
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/luminous-lightbox/2.3.2/Luminous.min.js"></script>
<script>
    new Luminous(document.querySelector('.popup-jadual'));
</script>
<script>
function toggleJadualModal() {
    const modal = document.getElementById('modalJadual');
    const content = document.getElementById('modalContent');

    if (modal.classList.contains('hidden')) {
        // Buka Modal
        modal.classList.remove('hidden');
        setTimeout(() => {
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        }, 10);
    } else {
        // Tutup Modal
        content.classList.remove('scale-100');
        content.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }
}

// Tutup kalau klik luar kotak putih
document.getElementById('modalJadual').addEventListener('click', function(e) {
    if (e.target === this) toggleJadualModal();
});
</script>
    
</body>

</html>