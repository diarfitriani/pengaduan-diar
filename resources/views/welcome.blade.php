<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Sarana Sekolah</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900 min-h-screen flex items-center justify-center p-4">
    <div class="text-center text-white max-w-2xl">
        <div class="mb-8">
            <svg class="w-24 h-24 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <h1 class="text-5xl font-bold mb-4">Pengaduan Sarana Sekolah</h1>
            <p class="text-xl opacity-90">Sistem pelaporan dan pengelolaan keluhan fasilitas sekolah</p>
        </div>

        <div class="mt-12">
            <a href="{{ route('login') }}" class="inline-block bg-white text-primary-700 py-4 px-10 rounded-2xl shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-200 text-lg font-semibold">
                <svg class="w-6 h-6 inline-block mr-2 -mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
                Login
            </a>
        </div>

        <div class="mt-16 text-sm opacity-75">
            <p>&copy; 2024 Sistem Pengaduan Sarana Sekolah. Built with Laravel 12.</p>
        </div>
    </div>
</body>
</html>