<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Bank Sampah Teratai Pampang') }} - Beranda</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>
    <body class="font-sans antialiased text-gray-900 bg-gray-100">
        <header class="sticky top-0 z-50 bg-white shadow-md">
            <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('landing') }}" class="flex items-center space-x-3">
                            <img src="{{ asset('images/Logo BSU Teratai Pampang.png') }}" alt="Logo Bank Sampah Teratai Pampang" class="block h-11 w-auto">
                            <span class="font-semibold text-lg text-gray-800 hidden md:block"> 
                                BSU Teratai Pampang
                            </span>
                        </a>
                    </div>
                    <div class="flex items-center space-x-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-md px-4 py-2 text-sm font-medium text-gray-600 hover:text-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-md px-4 py-2 text-sm font-medium text-gray-600 hover:text-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                                Daftar Anggota
                            </a>
                        @endauth
                    </div>
                </div>
            </nav>
        </header>

        <main>
            {{ $slot }}
        </main>

        <footer class="mt-12 bg-gray-800 py-8 text-white">
            <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
                <p>&copy; {{ date('Y') }} Bank Sampah Umum Teratai Pampang. All rights reserved.</p>
                {{-- Tambahkan info kontak atau link sosial media di sini jika perlu --}}
            </div>
        </footer>
    </body>
</html>