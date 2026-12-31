<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    
    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (Fast Load) -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
    
    <!-- Konfigurasi Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'montserrat': ['Montserrat', 'sans-serif'],
                    }
                }
            }
        }
    </script>
   
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center font-montserrat" >
        
    <div class="w-full max-w-md p-8 bg-white rounded-2xl shadow-2xl border border-blue-200">
        <div class="flex flex-col items-center mb-6">
            <img src="https://tuisyenakademikterbilang.com/images/logo baru.png" alt="Logo" class="w-40 h-40 mb-3 object-contain">
            <h1 class="text-3xl font-extrabold text-indigo-900 mb-1 text-center">Pusat Tuisyen Akademik Terbilang</h1>
            <p class="text-gray-500 text-sm">Sila login untuk akses dashboard</p>
        </div>
        
        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-200 text-center">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800 border border-red-200 text-center">
                {{ session('error') }}
            </div>
        @endif
        
        <form action="/login" method="POST" class="space-y-5">
            @csrf
          <div>
        <label class="block mb-1 font-semibold text-gray-700" for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" 
               class="w-full border @error('email') border-red-500 @else border-purple-800 @enderror rounded-2xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400" 
               required autofocus>
        @error('email')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block mb-1 font-semibold text-gray-700" for="password">Password</label>
        <input type="password" id="password" name="password" 
               class="w-full border @error('password') border-red-500 @else border-purple-800 @enderror rounded-2xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400" 
               required>
        @error('password')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center justify-between">
        <label class="flex items-center text-sm text-gray-600">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-purple-800 focus:ring-purple-500">
            <span class="ml-2">Ingat saya</span>
        </label>
        <a href="{{ route('password.request') }}" class="text-xs text-purple-800 hover:underline">Lupa Password?</a>
    </div>

    <div class="flex flex-col gap-3">
        <button type="submit" class="w-full bg-indigo-900 text-white py-3 rounded-2xl font-bold hover:bg-purple-900 transition shadow-md">
            Login
        </button>
        <div class="relative flex py-2 items-center">
            <div class="flex-grow border-t border-gray-300"></div>
            <span class="flex-shrink mx-4 text-gray-400 text-xs uppercase">Atau</span>
            <div class="flex-grow border-t border-gray-300"></div>
        </div>
        <a href="/daftar" class="w-full border-2 border-indigo-900 text-indigo-900 py-3 rounded-2xl font-bold text-center hover:bg-purple-50 transition">
            Daftar Pelajar 
        </a>
       
    </div>
        </form>
    </div>
</body>
</html>