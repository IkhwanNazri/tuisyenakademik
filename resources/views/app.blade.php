<!DOCTYPE html>
<html lang="ms">
<head>
    <script>try{if(localStorage.getItem('tema')==='gelap')document.documentElement.classList.add('dark')}catch(e){}</script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title inertia>Pusat Tuisyen Akademik Terbilang</title>
    <link rel="icon" href="/images/logo-pwa.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/inertia.js'])
    @inertiaHead
</head>
<body class="font-sans antialiased">
    @inertia
</body>
</html>
