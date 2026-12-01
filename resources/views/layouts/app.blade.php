<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Beauty and the Beast') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style> body { font-family: 'Poppins', sans-serif; } </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-rose-50/40 text-gray-600">

    {{-- Bar tipis di paling atas. Hapus blok ini kalau tidak mau. --}}
    <div class="bg-rose-500 text-white text-center text-xs tracking-widest py-1.5 uppercase">
        Beauty and the Beast &bull; Point of Sale
    </div>

    <div class="min-h-screen">
        {{-- Navbar penuh selebar layar (container-nya sudah diatur di dalam navigation) --}}
        @include('layouts.navigation')

        <main class="max-w-6xl mx-auto px-4 py-8">
            <div class="bg-white rounded-3xl border border-rose-100 shadow-sm min-h-[60vh] overflow-hidden">
                @isset($header)
                    <div class="px-6 pt-6 text-2xl font-extrabold text-gray-800">{{ $header }}</div>
                @endisset

                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>