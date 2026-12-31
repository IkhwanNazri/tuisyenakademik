<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- PWA Support -->
        <link rel="manifest" href="/manifest.json?v=2.0">
        <link rel="icon" type="image/png" sizes="32x32" href="/images/logo-pwa.webp?v=2.0">
        <link rel="icon" type="image/png" sizes="16x16" href="/images/logo-pwa.webp?v=2.0">
        <link rel="shortcut icon" href="/images/logo-pwa.webp?v=2.0">
        <meta name="theme-color" content="#4f46e5">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="Terbilang">
        <link rel="apple-touch-icon" href="/images/logo-pwa.webp?v=2.0">
        <link rel="apple-touch-icon" sizes="152x152" href="/images/logo-pwa.webp?v=2.0">
        <link rel="apple-touch-icon" sizes="180x180" href="/images/logo-pwa.webp?v=2.0">
        <link rel="apple-touch-icon" sizes="167x167" href="/images/logo-pwa.webp?v=2.0">
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js');
                });
            }
        </script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- PWA INSTALL PROMPT -->
        <div id="pwa-install-prompt" class="fixed bottom-6 left-6 right-6 z-[9999] hidden animate-in fade-in slide-in-from-bottom-10 duration-700">
            <div class="bg-white/95 backdrop-blur-xl p-6 rounded-[35px] shadow-2xl border border-indigo-50 flex flex-col gap-5 drop-shadow-2xl">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-white p-1 rounded-2xl flex-shrink-0 shadow-sm">
                        <img src="{{ asset('images/logo-pwa.webp') }}" class="w-full h-full object-contain rounded-xl" alt="App Logo" loading="lazy">
                    </div>
                    <div>
                        <h4 class="text-slate-900 font-black text-lg leading-tight tracking-tight px-1">Pasang App Terbilang</h4>
                        <p class="text-indigo-500 text-[10px] font-bold uppercase tracking-widest mt-1 px-1">Alami Pengalaman Premium</p>
                    </div>
                    <button onclick="hidePwaPrompt()" class="ml-auto w-8 h-8 flex items-center justify-center text-slate-400 hover:text-slate-600 transition-colors">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Android Prompt Content -->
                <div id="prompt-android" class="hidden">
                    <div id="android-auto-prompt" class="hidden">
                        <button id="pwa-install-btn" class="w-full py-4 bg-indigo-600 text-white rounded-[22px] font-black text-sm shadow-xl shadow-indigo-100 flex items-center justify-center gap-3 active:scale-95 transition-all">
                            PASANG APLIKASI SEKARANG
                        </button>
                    </div>
                    <div id="android-manual-prompt" class="hidden space-y-4">
                        <div class="p-4 bg-indigo-50/50 rounded-2xl flex items-start gap-4 border border-indigo-100">
                            <div class="bg-white w-8 h-8 rounded-full flex items-center justify-center shadow-sm text-indigo-600 text-sm font-black flex-shrink-0 italic">1</div>
                            <p class="text-xs font-bold text-slate-700 leading-snug">Klik butang <span class="bg-white px-2 py-1 rounded-lg shadow-sm mx-1 inline-flex items-center"><i class="fa-solid fa-ellipsis-vertical"></i></span> Tiga Titik di Chrome.</p>
                        </div>
                        <div class="p-4 bg-indigo-50/50 rounded-2xl flex items-start gap-4 border border-indigo-100">
                            <div class="bg-white w-8 h-8 rounded-full flex items-center justify-center shadow-sm text-indigo-600 text-sm font-black flex-shrink-0 italic">2</div>
                            <p class="text-xs font-bold text-slate-700 leading-snug">Pilih <span class="bg-white px-2 py-1 rounded-lg shadow-sm mx-1 font-black text-indigo-600 underline">Install App</span> atau <span class="bg-white px-2 py-1 rounded-lg shadow-sm mx-1 font-black text-indigo-600 underline">Add to Home Screen</span>.</p>
                        </div>
                    </div>
                    <p class="text-[9px] text-slate-400 text-center mt-3 font-bold uppercase tracking-tighter italic">Akses pantas tanpa perlu buka pelayar Web</p>
                </div>

                <!-- iOS Prompt Content -->
                <!-- <div id="prompt-ios" class="hidden space-y-4">
                    <div class="p-4 bg-indigo-50/50 rounded-2xl flex items-start gap-4 border border-indigo-100">
                        <div class="bg-white w-8 h-8 rounded-full flex items-center justify-center shadow-sm text-indigo-600 text-sm font-black flex-shrink-0 italic">1</div>
                        <p class="text-xs font-bold text-slate-700 leading-snug">Klik butang <span class="bg-white px-2 py-1 rounded-lg shadow-sm mx-1 inline-flex items-center"><i class="fa-solid fa-share-nodes text-blue-500"></i> Share</span> di bar navigasi Safari anda.</p>
                    </div>
                    <div class="p-4 bg-indigo-50/50 rounded-2xl flex items-start gap-4 border border-indigo-100">
                        <div class="bg-white w-8 h-8 rounded-full flex items-center justify-center shadow-sm text-indigo-600 text-sm font-black flex-shrink-0 italic">2</div>
                        <p class="text-xs font-bold text-slate-700 leading-snug">Skrol ke bawah dan pilih <span class="bg-white px-2 py-1 rounded-lg shadow-sm mx-1 font-black text-indigo-600 underline">Add to Home Screen</span>.</p>
                    </div>
                </div> -->
            </div>
        </div>

        <script>
            let deferredPrompt;
            const pwaPrompt = document.getElementById('pwa-install-prompt');
            const androidPrompt = document.getElementById('prompt-android');
            const iosPrompt = document.getElementById('prompt-ios');
            const installBtn = document.getElementById('pwa-install-btn');

            // Check if app is already in standalone mode
            const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                deferredPrompt = e;
                
                if (!isStandalone) {
                     pwaPrompt.classList.remove('hidden');
                     androidPrompt.classList.remove('hidden');
                     document.getElementById('android-auto-prompt').classList.remove('hidden');
                }
            });

            window.addEventListener('load', () => {
                const isAndroid = /Android/.test(navigator.userAgent);
                const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;

                if (isAndroid && !isStandalone) {
                    // If beforeinstallprompt didn't fire after 4 seconds, show manual instructions
                    setTimeout(() => {
                        if (!isStandalone && !deferredPrompt && pwaPrompt.classList.contains('hidden')) {
                             pwaPrompt.classList.remove('hidden');
                             androidPrompt.classList.remove('hidden');
                             document.getElementById('android-manual-prompt').classList.remove('hidden');
                        }
                    }, 4000);
                }

                if (isIOS && !isStandalone) {
                    setTimeout(() => {
                        if (!isStandalone) showIOSPrompt();
                    }, 3000);
                }
            });

            function showAndroidPrompt() {
                pwaPrompt.classList.remove('hidden');
                androidPrompt.classList.remove('hidden');
            }

            function showIOSPrompt() {
                // Only show for iOS if not already standalone
                pwaPrompt.classList.remove('hidden');
                iosPrompt.classList.remove('hidden');
            }

            function hidePwaPrompt() {
                pwaPrompt.classList.add('animate-out', 'fade-out', 'slide-out-to-bottom-10');
                setTimeout(() => pwaPrompt.classList.add('hidden'), 500);
            }

            if (installBtn) {
                installBtn.addEventListener('click', async () => {
                    if (deferredPrompt) {
                        try {
                            deferredPrompt.prompt();
                            const { outcome } = await deferredPrompt.userChoice;
                            console.log(`User response to the install prompt: ${outcome}`);
                            if (outcome === 'accepted') {
                                hidePwaPrompt();
                            }
                        } catch (err) {
                            console.error('PWA Install Error:', err);
                            // Fallback: hide prompt and tell user how to do it manually
                            alert('Sila klik butang 3 titik di atas dan pilih "Install App" atau "Add to Home Screen"');
                        }
                        deferredPrompt = null;
                    } else {
                        // If browser doesn't support automatic prompt, show manual instruction
                         alert('Sila klik butang 3 titik di Chrome (Android) dan pilih "Install App"');
                    }
                });
            }
        </script>
    </body>
</html>
